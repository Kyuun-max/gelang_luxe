<?php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'MidtransHelper.php'; 

class OrderController {
    private $mysqli;

    public function __construct($db) {
        $this->mysqli = $db;
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    public function checkout() {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header("Location: " . BASE_URL . "/home");
            exit;
        }

        $ids = implode(',', array_keys($cart));
        $res = $this->mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
        
        $items = [];
        $item_details = [];
        
        // PENTING: Reset total jadi 0 dulu
        $calculated_gross_amount = 0;

        while($row = $res->fetch_assoc()) {
            $qty = (int) $cart[$row['id']];
            
            // 1. Pastikan Harga Integer (Bulat)
            // Midtrans menolak desimal (koma). Kita bulatkan ke bawah.
            $price_int = (int) $row['price'];

            // 2. Masukkan ke Item Details Midtrans
            $item_details[] = [
                'id'       => substr($row['id'], 0, 50),       // Max 50 char
                'price'    => $price_int,                      // Wajib Integer
                'quantity' => $qty,                            // Wajib Integer
                'name'     => substr($row['name'], 0, 49)      // Max 50 char (potong jika kepanjangan)
            ];

            // 3. HITUNG TOTAL DARI HARGA YANG SUDAH DIBULATKAN (Supaya Klop)
            $calculated_gross_amount += ($price_int * $qty);

            // Data untuk View (Tampilan)
            $row['qty'] = $qty;
            $items[] = $row;
        }

        // Variabel $total untuk View
        $total = $calculated_gross_amount;

        // 4. Buat Order ID yang Unik & Pendek
        // Format: ORD-Time-UserID (Contoh: ORD-167822-12)
        $orderIdCustom = 'ORD-' . time() . '-' . rand(100,999);

        // 5. Susun Parameter Akhir
        $params = [
            'transaction_details' => [
                'order_id'     => $orderIdCustom,
                'gross_amount' => $calculated_gross_amount, // Harus sama persis dengan sum(item_details)
            ],
            'item_details' => $item_details,
            'customer_details' => [
                'first_name' => substr($_SESSION['user'], 0, 20), // Batasi panjang nama
                'email'      => 'user@test.com', // Email dummy dulu agar aman
                'phone'      => '08123456789'
            ]
        ];

        // 6. Debugging (Opsional: Jika masih error, uncomment baris bawah ini untuk lihat JSON)
        // echo "<pre>"; print_r(json_encode($params, JSON_PRETTY_PRINT)); die();

        try {
            // Minta Token
            $snapToken = MidtransHelper::getSnapToken($params);
            
            // Jika berhasil, tampilkan View
            require PROJECT_ROOT . DS . 'views' . DS . 'cart' . DS . 'checkout.php';
            
        } catch (Exception $e) {
            // Tampilkan error di layar putih agar jelas penyebabnya
            die("<h3>Gagal Koneksi Midtrans</h3><p>Pesan Error: " . $e->getMessage() . "</p><br><p>Tips: Pastikan Server Key benar (Access Denied) atau Data Produk valid (Bad Request).</p>");
        }
    }

    public function success() {
        unset($_SESSION['cart']);
        require PROJECT_ROOT . DS . 'views' . DS . 'cart' . DS . 'success.php';
    }

    
    public function history() {
        $user_id = $_SESSION['user_id'];

        // Ambil semua pesanan milik user ini, urutkan dari yang terbaru
        // Kita gunakan LEFT JOIN ke order_items untuk menghitung total item (opsional tapi bagus)
        $query = "
            SELECT o.*, 
            (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
            FROM orders o 
            WHERE o.user_id = ? 
            ORDER BY o.created_at DESC
        ";
        
        $stmt = $this->mysqli->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        require PROJECT_ROOT . DS . 'views' . DS . 'order' . DS . 'history.php';
    }

    
}

?>