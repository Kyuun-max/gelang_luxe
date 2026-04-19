<?php
// Pastikan AuthHelper diload
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class ProductController {
    private $mysqli;

    public function __construct($db) {
        $this->mysqli = $db;
        // Cek Role: Hanya Admin dan Superadmin yang boleh masuk
        if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'superadmin')) {
             header("Location: " . BASE_URL . "/auth/login");
             exit;
        }
    }

    // 1. TAMPILKAN LIST PRODUK
    public function index() {
        $seller_id = $_SESSION['user_id'];
        
        if ($_SESSION['role'] == 'superadmin') {
            $stmt = $this->mysqli->prepare("SELECT * FROM products ORDER BY created_at DESC");
        } else {
            $stmt = $this->mysqli->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
            $stmt->bind_param("i", $seller_id);
        }
        
        $stmt->execute();
        $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        require PROJECT_ROOT . DS . 'views' . DS . 'admin' . DS . 'products.php';
    }

    // 2. SIMPAN PRODUK BARU
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $seller_id = $_SESSION['user_id'];
            $name  = $_POST['name'];
            $price = $_POST['price'];
            $desc  = $_POST['description'];
            $stock = $_POST['stock'];

            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES["image"]["name"]);
                $targetFile = UPLOAD_PATH . $fileName; 
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

                if (in_array($imageFileType, ALLOWED_EXTENSIONS) && $_FILES["image"]["size"] <= MAX_FILE_SIZE) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                        $imagePath = $fileName;
                    } else {
                        echo "<script>alert('Gagal upload gambar.'); window.history.back();</script>"; return;
                    }
                } else {
                    echo "<script>alert('Format/Ukuran file salah.'); window.history.back();</script>"; return;
                }
            }

            $stmt = $this->mysqli->prepare("INSERT INTO products (seller_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issdis", $seller_id, $name, $desc, $price, $stock, $imagePath);
            
            if ($stmt->execute()) {
                header("Location: " . BASE_URL . "/product/index");
            } else {
                echo "Error: " . $stmt->error;
            }
        }
    }

    // 3. EDIT PRODUK (Tampilkan Form) -> INI YANG TADI ERROR
    public function edit($id) {
        $seller_id = $_SESSION['user_id'];
        
        // Ambil data produk (Cek kepemilikan jika bukan superadmin)
        if ($_SESSION['role'] == 'superadmin') {
            $stmt = $this->mysqli->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
        } else {
            $stmt = $this->mysqli->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
            $stmt->bind_param("ii", $id, $seller_id);
        }

        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if (!$product) {
            echo "<script>alert('Produk tidak ditemukan atau akses ditolak.'); window.location.href='" . BASE_URL . "/product/index';</script>";
            return;
        }

        // Tampilkan View Edit
        require PROJECT_ROOT . DS . 'views' . DS . 'admin' . DS . 'product_edit.php';
    }

    // 4. UPDATE PRODUK (Simpan Perubahan) -> INI JUGA PERLU
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $seller_id = $_SESSION['user_id'];
            $name  = $_POST['name'];
            $price = $_POST['price'];
            $desc  = $_POST['description'];
            $stock = $_POST['stock'];

            // Logika Update Gambar (Hanya jika ada upload baru)
            $imageQueryPart = ""; 
            $params = [$name, $desc, $price, $stock];
            $types = "ssdi";

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES["image"]["name"]);
                $targetFile = UPLOAD_PATH . $fileName;
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

                if (in_array($imageFileType, ALLOWED_EXTENSIONS) && $_FILES["image"]["size"] <= MAX_FILE_SIZE) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                        $imageQueryPart = ", image = ?";
                        $params[] = $fileName;
                        $types .= "s";
                    }
                }
            }

            $params[] = $id;
            $types .= "i";

            $whereClause = "WHERE id = ?";
            if ($_SESSION['role'] !== 'superadmin') {
                $whereClause .= " AND seller_id = ?";
                $params[] = $seller_id;
                $types .= "i";
            }

            $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ? $imageQueryPart $whereClause";
            
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                header("Location: " . BASE_URL . "/product/index");
            } else {
                echo "Gagal update: " . $stmt->error;
            }
        }
    }

    // 5. HAPUS PRODUK
    public function delete($id) {
        $seller_id = $_SESSION['user_id'];
        
        if ($_SESSION['role'] == 'superadmin') {
             $stmt = $this->mysqli->prepare("DELETE FROM products WHERE id = ?");
             $stmt->bind_param("i", $id);
        } else {
             $stmt = $this->mysqli->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
             $stmt->bind_param("ii", $id, $seller_id);
        }
        
        $stmt->execute();
        header("Location: " . BASE_URL . "/product/index");
    }
}
?>