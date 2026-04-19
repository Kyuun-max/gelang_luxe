<?php
class CartController {
    private $mysqli;

    public function __construct($db) {
        $this->mysqli = $db;
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = []; // Inisialisasi keranjang kosong
        }
    }

    // Tambah item ke session
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['product_id'];
            
            // Cek stok di DB dulu (opsional, tapi disarankan)
            $stmt = $this->mysqli->prepare("SELECT stock FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $prod = $stmt->get_result()->fetch_assoc();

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

    // Lihat isi keranjang
    public function view() {
        $cartItems = [];
        $totalPrice = 0;

        if (!empty($_SESSION['cart'])) {
            // Ambil detail produk berdasarkan ID yang ada di session
            $ids = implode(',', array_keys($_SESSION['cart']));
            $result = $this->mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
            
            while ($row = $result->fetch_assoc()) {
                $row['qty'] = $_SESSION['cart'][$row['id']];
                $row['subtotal'] = $row['price'] * $row['qty'];
                $totalPrice += $row['subtotal'];
                $cartItems[] = $row;
            }
        }
        require '../views/cart/view.php';
    }

    // Hapus item
    public function remove($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: " . BASE_URL . "/cart/view");
    }
    
    // Kosongkan
    public function clear() {
        $_SESSION['cart'] = [];
        header("Location: " . BASE_URL . "/cart/view");
    }
}
?>