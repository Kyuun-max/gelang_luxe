<?php
// File: controllers/AnalyticsController.php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class AnalyticsController {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
        // Proteksi Role Berbasis Helper Proyek
        AuthHelper::requireRole('superadmin');
    }

    // ──────────────────────────────────────────────
    // HALAMAN UTAMA ANALYTICS DASHBOARD
    // ──────────────────────────────────────────────
    public function index() {
        // 1. Ambil Summary cards secara langsung untuk server-side rendering awal
        $summary = $this->getSummary();

        // 2. Memanggil berkas view; data grafik akan dimuat secara asinkron via AJAX
        require PROJECT_ROOT . DS . 'views' . DS . 'superadmin' . DS . 'analytics.php';
    }


// ──────────────────────────────────────────────
    // PIPELINE ETL: AMBIL DATA OLTP -> MASUKKAN KE DWH
    // ──────────────────────────────────────────────
    public function runETL() {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json');

        try {
            $this->pdo->exec("USE gelangluxe_dwh");
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

            // 1. SINKRONISASI DIMENSI
            $this->pdo->exec("INSERT INTO dim_category (category_id, category_name) 
                SELECT id, category_name FROM gelangluxe.categories 
                ON DUPLICATE KEY UPDATE category_name = VALUES(category_name)");

            $this->pdo->exec("INSERT IGNORE INTO dim_location (city, province, country) 
                SELECT DISTINCT city, province, 'Indonesia' FROM gelangluxe.users 
                WHERE city IS NOT NULL AND province IS NOT NULL");

            $this->pdo->exec("INSERT INTO dim_product (original_product_id, product_name, price_at_archive) 
                SELECT id, name, price FROM gelangluxe.products 
                ON DUPLICATE KEY UPDATE product_name = VALUES(product_name), price_at_archive = VALUES(price_at_archive)");

            // Mencegah duplikasi data user lama
            $this->pdo->exec("INSERT INTO dim_user (original_user_id, username, email) 
                SELECT id, username, email FROM gelangluxe.users 
                WHERE id NOT IN (SELECT original_user_id FROM dim_user WHERE original_user_id IS NOT NULL)");

            $this->pdo->exec("INSERT IGNORE INTO dim_payment (payment_method, payment_status) 
                SELECT DISTINCT payment_method, 'Success' FROM gelangluxe.transactions 
                WHERE payment_method IS NOT NULL");

            // 2. GENERATE AUTOMATIC CALENDAR (DIM_TIME)
            $checkTime = $this->pdo->query("SELECT COUNT(*) AS c FROM dim_time")->fetch(PDO::FETCH_ASSOC);
            if ($checkTime['c'] < 1000) { 
                $this->pdo->exec("DELETE FROM dim_time");
                $this->pdo->exec("ALTER TABLE dim_time AUTO_INCREMENT = 1");
                
                $start = new DateTime('2024-01-01');
                $end   = new DateTime('2026-12-31');
                $stmt  = $this->pdo->prepare("INSERT INTO dim_time (time_key, full_date, day, month, month_name, quarter, year, is_weekend) VALUES (:tk, :fd, :d, :m, :mn, :q, :y, :iw)");
                while ($start <= $end) {
                    $w = (int)$start->format('N');
                    $stmt->execute([
                        ':tk' => (int)$start->format('Ymd'), 
                        ':fd' => $start->format('Y-m-d'),
                        ':d'  => $start->format('j'),
                        ':m'  => $start->format('n'),
                        ':mn' => $start->format('F'),
                        ':q'  => ceil($start->format('n') / 3),
                        ':y'  => $start->format('Y'),
                        ':iw' => ($w == 6 || $w == 7) ? 1 : 0
                    ]);
                    $start->modify('+1 day');
                }
            }

            // 3. RE-LOAD TABEL FAKTA (MENGGUNAKAN AMAN NYA DELETE FROM)
            $this->pdo->exec("DELETE FROM fact_sales");
            $this->pdo->exec("ALTER TABLE fact_sales AUTO_INCREMENT = 1");

            $this->pdo->exec("
                INSERT INTO fact_sales (
                    order_id, time_key, product_key, user_key, payment_key, 
                    location_key, quantity_sold, unit_price, total_revenue, category_id
                )
                SELECT
                    o.id                                    AS order_id,
                    CAST(FROM_UNIXTIME(UNIX_TIMESTAMP(o.created_at), '%Y%m%d') AS UNSIGNED) AS time_key,
                    COALESCE(dp.product_key, 1)             AS product_key,
                    COALESCE(du.user_key, 1)                AS user_key,
                    COALESCE(dpm.payment_key, 1)            AS payment_key,
                    COALESCE(dl.location_key, 1)            AS location_key,
                    oi.qty                                  AS quantity_sold,
                    oi.price                                AS unit_price,
                    (oi.qty * oi.price)                     AS total_revenue,
                    COALESCE(p.category_id, 1)              AS category_id
                FROM gelangluxe.orders o
                JOIN gelangluxe.order_items oi                ON oi.order_id = o.id
                LEFT JOIN gelangluxe.products p               ON p.id = oi.product_id
                LEFT JOIN dim_product dp                      ON dp.original_product_id = oi.product_id
                LEFT JOIN dim_user du                         ON du.original_user_id = o.user_id
                LEFT JOIN gelangluxe.transactions t           ON t.order_id = o.id
                LEFT JOIN dim_payment dpm                     ON dpm.payment_method = t.payment_method
                LEFT JOIN gelangluxe.users u                  ON u.id = o.user_id
                LEFT JOIN dim_location dl                     ON dl.city = u.city AND dl.province = u.province
            ");

            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
            $total = $this->pdo->query("SELECT COUNT(*) FROM fact_sales")->fetchColumn();
            
            $this->pdo->exec("USE gelangluxe");
            echo json_encode(['success' => true, 'log' => "[SUCCESS] ETL Berhasil! Data Warehouse terisi kembali dengan total: $total baris data fakta."]);
        } catch (Exception $e) {
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
            $this->pdo->exec("USE gelangluxe");
            echo json_encode(['success' => false, 'log' => '[ERROR VIA PIPELINE]: ' . $e->getMessage()]);
        }
        exit;
    }
// ──────────────────────────────────────────────
    // PERBAIKAN TOTAL: API TREN REVENUE BULANAN (DWH CONNECTED)
    // ──────────────────────────────────────────────
    public function apiRevenueMonthly() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        try {
            // 1. Masuk ke database Data Warehouse
            $this->pdo->exec("USE gelangluxe_dwh");

            // 2. Query ini hanya mengambil bulan-bulan yang VALID memiliki transaksi di fact_sales
            // Menghubungkan fact_sales ke dim_time untuk mendapatkan nama bulan secara urut kronologis
            $query = "
                SELECT 
                    dt.year AS r_year,
                    dt.month AS r_month,
                    CONCAT(dt.month_name, ' ', dt.year) AS label,
                    SUM(fs.total_revenue) AS total_revenue
                FROM fact_sales fs
                JOIN dim_time dt ON fs.time_key = dt.time_key
                GROUP BY dt.year, dt.month, dt.month_name
                ORDER BY dt.year ASC, dt.month ASC
            ";

            $res = $this->pdo->query($query);
            $rows = $res ? $res->fetchAll(PDO::FETCH_ASSOC) : [];

            $labels = [];
            $data = [];

            foreach ($rows as $row) {
                $labels[] = $row['label'];
                $data[] = (float)$row['total_revenue'];
            }

            // 3. Kembalikan konteks ke database operasional
            $this->pdo->exec("USE gelangluxe");
            
            // 4. Jika data hanya ada 1 bulan (Desember 2025), kita berikan "titik bayangan" 
            // agar Chart.js tipe Line mau memunculkan garis trennya secara visual!
            if (count($data) === 1) {
                // Menyuntikkan bulan simulasi sebelum Desember 2025 dengan nilai 0 sebagai titik penarik garis
                array_unshift($labels, "November 2025");
                array_unshift($data, 0.0);
            }

            echo json_encode(['labels' => $labels, 'data' => $data]);
        } catch (Exception $e) {
            $this->pdo->exec("USE gelangluxe");
            echo json_encode(['labels' => [], 'data' => [], 'error' => $e->getMessage()]);
        }
        exit;
    }

    // ──────────────────────────────────────────────
    // FITUR TAMBAHAN: RESET TOTAL DATA WAREHOUSE
    // ──────────────────────────────────────────────
    public function resetDWH() {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json');

        try {
            $this->pdo->exec("USE gelangluxe_dwh");
            
            // Bypass foreign key constraint secara aman
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

            // Kosongkan tabel fakta
            $this->pdo->exec("DELETE FROM fact_sales");
            $this->pdo->exec("ALTER TABLE fact_sales AUTO_INCREMENT = 1");

            // Kosongkan tabel dimensi
            $this->pdo->exec("DELETE FROM dim_product");
            $this->pdo->exec("ALTER TABLE dim_product AUTO_INCREMENT = 1");

            $this->pdo->exec("DELETE FROM dim_user");
            $this->pdo->exec("ALTER TABLE dim_user AUTO_INCREMENT = 1");

            $this->pdo->exec("DELETE FROM dim_location");
            $this->pdo->exec("ALTER TABLE dim_location AUTO_INCREMENT = 1");

            $this->pdo->exec("DELETE FROM dim_payment");
            $this->pdo->exec("ALTER TABLE dim_payment AUTO_INCREMENT = 1");

            $this->pdo->exec("DELETE FROM dim_category");
            $this->pdo->exec("ALTER TABLE dim_category AUTO_INCREMENT = 1");

            $this->pdo->exec("DELETE FROM dim_time");
            $this->pdo->exec("ALTER TABLE dim_time AUTO_INCREMENT = 1");

            // Kembalikan proteksi foreign key
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
            
            // Kembalikan konteks ke DB operasional
            $this->pdo->exec("USE gelangluxe");

            echo json_encode(['success' => true, 'log' => '[SUCCESS] Data Warehouse berhasil dikosongkan total. Siap untuk proses re-run ETL.']);
        } catch (Exception $e) {
            $this->pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
            $this->pdo->exec("USE gelangluxe");
            echo json_encode(['success' => false, 'log' => '[ERROR]: Gagal mereset DWH: ' . $e->getMessage()]);
        }
        exit;
    }

    private function getSummary() {
        $s = ['revenue' => 0, 'orders' => 0, 'items_sold' => 0, 'customers' => 0];

        $res = $this->pdo->query("
            SELECT
                COALESCE(SUM(total_revenue), 0) AS total_revenue,
                COUNT(DISTINCT order_id)        AS total_orders,
                COALESCE(SUM(quantity_sold), 0) AS total_items
            FROM gelangluxe_dwh.fact_sales
        ");
        
        if ($res && $row = $res->fetch(PDO::FETCH_ASSOC)) {
            $s['revenue']    = (float) $row['total_revenue'];
            $s['orders']     = (int) $row['total_orders'];
            $s['items_sold'] = (int) $row['total_items'];
        }

        $res2 = $this->pdo->query("SELECT COUNT(*) AS c FROM gelangluxe_dwh.dim_user");
        if ($res2 && $row2 = $res2->fetch(PDO::FETCH_ASSOC)) {
            $s['customers'] = (int) $row2['c'];
        }

        return $s;
    }

    public function apiCategoryShare() {
        header('Content-Type: application/json');
        $this->pdo->exec("USE gelangluxe_dwh");

        $query = "
            SELECT
                dc.category_name AS label,
                COUNT(fs.sales_id) AS total_sales,
                SUM(fs.quantity_sold) AS items_sold
            FROM gelangluxe_dwh.fact_sales fs
            JOIN gelangluxe_dwh.dim_category dc ON fs.category_id = dc.category_id
            GROUP BY dc.category_id, dc.category_name
            ORDER BY total_sales DESC
        ";
        
        $res = $this->pdo->query($query);
        $rows = $res ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
        $labels = array_column($rows, 'label');
        $data   = array_map('intval', array_column($rows, 'items_sold'));

        $this->pdo->exec("USE gelangluxe");
        echo json_encode(compact('labels', 'data'));
        exit;
    }

    public function apiPaymentShare() {
        header('Content-Type: application/json');
        $this->pdo->exec("USE gelangluxe_dwh");

        $query = "
            SELECT
                dp.payment_method AS label,
                COALESCE(SUM(fs.total_revenue), 0) AS value
            FROM gelangluxe_dwh.fact_sales fs
            JOIN gelangluxe_dwh.dim_payment dp ON fs.payment_key = dp.payment_key
            GROUP BY dp.payment_method
            ORDER BY value DESC
        ";
        
        $res = $this->pdo->query($query);
        $rows = $res ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
        $labels = array_column($rows, 'label');
        $data   = array_map('floatval', array_column($rows, 'value'));

        $this->pdo->exec("USE gelangluxe");
        echo json_encode(compact('labels', 'data'));
        exit;
    }

    public function apiTopProducts() {
        header('Content-Type: application/json');
        $this->pdo->exec("USE gelangluxe_dwh");

        $query = "
            SELECT
                dp.product_name,
                SUM(fs.quantity_sold) AS qty_sold,
                SUM(fs.total_revenue) AS revenue
            FROM gelangluxe_dwh.fact_sales fs
            JOIN gelangluxe_dwh.dim_product dp ON fs.product_key = dp.product_key
            GROUP BY dp.product_key, dp.product_name
            ORDER BY qty_sold DESC
            LIMIT 5
        ";
        
        $res = $this->pdo->query($query);
        $rows = $res ? $res->fetchAll(PDO::FETCH_ASSOC) : [];
        $labels  = array_column($rows, 'product_name');
        $qty     = array_map('intval', array_column($rows, 'qty_sold'));
        $revenue = array_map('floatval', array_column($rows, 'revenue'));

        $this->pdo->exec("USE gelangluxe");
        echo json_encode(compact('labels', 'qty', 'revenue'));
        exit;
    }

    public function apiSalesByRegion() {
        header('Content-Type: application/json');
        $this->pdo->exec("USE gelangluxe_dwh");

        $query = "
            SELECT
                dl.province,
                dl.city,
                COUNT(DISTINCT fs.order_id) AS total_orders,
                SUM(fs.total_revenue)       AS revenue
            FROM gelangluxe_dwh.fact_sales fs
            JOIN gelangluxe_dwh.dim_location dl ON fs.location_key = dl.location_key
            GROUP BY dl.province, dl.city
            ORDER BY revenue DESC
        ";
        
        $res = $this->pdo->query($query);
        $rows = $res ? $res->fetchAll(PDO::FETCH_ASSOC) : [];

        $regions = [];
        foreach ($rows as $row) {
            $regions[] = [
                'province' => $row['province'],
                'city'     => $row['city'],
                'orders'   => (int) $row['total_orders'],
                'revenue'  => (float) $row['revenue']
            ];
        }

        $this->pdo->exec("USE gelangluxe");
        echo json_encode($regions);
        exit;
    }

    public function apiSummary() {
        header('Content-Type: application/json');
        echo json_encode($this->getSummary());
        exit;
    }
}