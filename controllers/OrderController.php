<?php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'MidtransHelper.php'; 

class OrderController {
    private $pdo;

    public function __construct($db) {
        // Pastikan $db adalah instance dari PDO
        $this->pdo = $db;
        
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

        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        
        $items = [];
        $item_details = [];
        $total = 0; 

        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $qty = (int) $cart[$row['id']];
            $price_int = (int) $row['price'];

            $item_details[] = [
                'id'       => (string)$row['id'],
                'price'    => $price_int,
                'quantity' => $qty,
                'name'     => substr($row['name'], 0, 50)
            ];

            $total += ($price_int * $qty);
            $row['qty'] = $qty;
            $items[] = $row;
        }

        $orderIdCustom = 'ORD-' . time() . '-' . rand(100, 999);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderIdCustom,
                'gross_amount' => $total, 
            ],
            'item_details' => $item_details,
            'customer_details' => [
                'first_name' => substr($_SESSION['user'] ?? 'Customer', 0, 20),
                'email'      => 'user@test.com',
                'phone'      => '08123456789'
            ]
        ];

        try {
            $snapToken = MidtransHelper::getSnapToken($params);
            // Simpan ke session sementara agar bisa diakses di proses() jika perlu
            $_SESSION['last_snap_token'] = $snapToken;
            
            require PROJECT_ROOT . DS . 'views' . DS . 'cart' . DS . 'checkout.php';
        } catch (Exception $e) {
            die("<h3>Gagal Koneksi Midtrans</h3><p>Pesan Error: " . $e->getMessage() . "</p>");
        }
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/cart/view");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $cart = $_SESSION['cart'] ?? [];
        $snapToken = $_SESSION['last_snap_token'] ?? null;

        if (empty($cart)) {
            header("Location: " . BASE_URL . "/home");
            exit;
        }

        $order_id_custom = $_POST['order_id'] ?? ('ORD-' . time() . '-' . rand(100, 999));
        $total_price = 0;

        $this->pdo->beginTransaction();

        try {
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            
            $products_data = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $products_data[$row['id']] = $row;
                $total_price += ((int)$row['price'] * (int)$cart[$row['id']]);
            }

            // Insert ke orders dengan menyimpan snap_token
            $sql = "INSERT INTO orders (user_id, order_id_custom, total_price, status, created_at, snap_token) VALUES (?, ?, ?, ?, NOW(), ?)";
            $stmt_order = $this->pdo->prepare($sql);
            $stmt_order->execute([$user_id, $order_id_custom, $total_price, 'pending', $snapToken]);
            $order_db_id = $this->pdo->lastInsertId();

            $stmt_item = $this->pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_stock = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach ($cart as $product_id => $qty) {
                $price = (int)$products_data[$product_id]['price'];
                $stmt_item->execute([$order_db_id, $product_id, $qty, $price]);
                $stmt_stock->execute([$qty, $product_id]);
            }

            $this->pdo->commit();
            unset($_SESSION['last_snap_token']); // Bersihkan token dari session

            echo json_encode(['status' => 'success', 'message' => 'Order berhasil dibuat']);
            exit;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    public function success() {
        unset($_SESSION['cart']);
        require PROJECT_ROOT . DS . 'views' . DS . 'cart' . DS . 'success.php';
    }

    public function history() {
        $user_id = $_SESSION['user_id'];

        $query = "
            SELECT o.*, 
            (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
            FROM orders o 
            WHERE o.user_id = ? 
            ORDER BY o.created_at DESC
        ";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$user_id]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require PROJECT_ROOT . DS . 'views' . DS . 'order' . DS . 'history.php';
    }
}