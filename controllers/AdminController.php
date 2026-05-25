<?php
// Pastikan path helper benar (gunakan require_once dengan PROJECT_ROOT)
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class AdminController {
    private $mysqli;

    public function __construct($db) {
        $this->mysqli = $db;
        // Pastikan hanya Admin yang bisa akses
        AuthHelper::requireRole('admin'); 
    }

    public function dashboard() {
        $seller_id = $_SESSION['user_id'];

        // 1. Hitung Total Produk (Ganti bind_param dengan execute array)
        $stmt = $this->mysqli->prepare("SELECT COUNT(*) as total, SUM(stock) as total_stock FROM products WHERE seller_id = :seller_id");
        $stmt->execute(['seller_id' => $seller_id]);
        $prodStats = $stmt->fetch(PDO::FETCH_ASSOC); // Gunakan fetch() di PDO

        // 2. Hitung Total Pendapatan & Item Terjual
        $query = "
            SELECT 
                COALESCE(SUM(oi.price * oi.qty), 0) as revenue,
                COALESCE(SUM(oi.qty), 0) as items_sold
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE p.seller_id = :seller_id
        ";
        $stmt = $this->mysqli->prepare($query);
        $stmt->execute(['seller_id' => $seller_id]);
        $salesStats = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Ambil 5 Transaksi Terakhir
        $queryOrders = "
            SELECT 
                o.id as order_id, 
                p.name as product_name, 
                oi.qty, 
                (oi.price * oi.qty) as subtotal, 
                o.created_at,
                u.username as buyer_name
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.seller_id = :seller_id
            ORDER BY o.created_at DESC LIMIT 5
        ";
        $stmt = $this->mysqli->prepare($queryOrders);
        $stmt->execute(['seller_id' => $seller_id]);
        $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC); // Gunakan fetchAll() di PDO

        require PROJECT_ROOT . DS . 'views' . DS . 'admin' . DS . 'dashboard.php';
    }
}
?>