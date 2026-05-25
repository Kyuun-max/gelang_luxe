<?php
class CartController {
    private $pdo; // Ubah $mysqli menjadi $pdo

    public function __construct($db) {
        $this->pdo = $db; // Pastikan $db adalah instance PDO
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['product_id'];
            
            // Ganti bind_param dengan execute array
            $stmt = $this->pdo->prepare("SELECT stock FROM products WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $prod = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($prod && $prod['stock'] > 0) {
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]++;
                } else {
                    $_SESSION['cart'][$id] = 1;
                }
            }
            header("Location: " . BASE_URL . "/cart/view");
        }
    }

    public function view() {
        $cartItems = [];
        $totalPrice = 0;

        if (!empty($_SESSION['cart'])) {
            $ids = array_keys($_SESSION['cart']);
            // Menggunakan prepare untuk IN clause yang lebih aman
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $row['qty'] = $_SESSION['cart'][$row['id']];
                $row['subtotal'] = $row['price'] * $row['qty'];
                $totalPrice += $row['subtotal'];
                $cartItems[] = $row;
            }
        }
        require '../views/cart/view.php';
    }

    public function remove($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: " . BASE_URL . "/cart/view");
    }
    
    public function clear() {
        $_SESSION['cart'] = [];
        header("Location: " . BASE_URL . "/cart/view");
    }
}
?>