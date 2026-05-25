<?php
// Pastikan AuthHelper diload
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class ProductController {
    private $pdo;

    public function __construct($db) {
        // Pastikan menggunakan instance dari PDO sesuai arsitektur proyek
        $this->pdo = $db;
        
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
            $stmt = $this->pdo->prepare("SELECT * FROM products ORDER BY created_at DESC");
            $stmt->execute();
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
            $stmt->execute([$seller_id]);
        }
        
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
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

            $stmt = $this->pdo->prepare("INSERT INTO products (seller_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$seller_id, $name, $desc, $price, $stock, $imagePath])) {
                header("Location: " . BASE_URL . "/product/index");
            } else {
                $errorInfo = $stmt->errorInfo();
                echo "Error: " . $errorInfo[2];
            }
        }
    }

    // 3. EDIT PRODUK (Tampilkan Form)
    public function edit($id) {
        $seller_id = $_SESSION['user_id'];
        
        // Ambil data produk (Cek kepemilikan jika bukan superadmin)
        if ($_SESSION['role'] == 'superadmin') {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
            $stmt->execute([$id, $seller_id]);
        }

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            echo "<script>alert('Produk tidak ditemukan atau akses ditolak.'); window.location.href='" . BASE_URL . "/product/index';</script>";
            return;
        }

        // Tampilkan View Edit
        require PROJECT_ROOT . DS . 'views' . DS . 'admin' . DS . 'product_edit.php';
    }

    // 4. UPDATE PRODUK (Simpan Perubahan)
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

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES["image"]["name"]);
                $targetFile = UPLOAD_PATH . $fileName;
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

                if (in_array($imageFileType, ALLOWED_EXTENSIONS) && $_FILES["image"]["size"] <= MAX_FILE_SIZE) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                        $imageQueryPart = ", image = ?";
                        $params[] = $fileName;
                    }
                }
            }

            $params[] = $id;

            $whereClause = "WHERE id = ?";
            if ($_SESSION['role'] !== 'superadmin') {
                $whereClause .= " AND seller_id = ?";
                $params[] = $seller_id;
            }

            $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ? $imageQueryPart $whereClause";
            
            $stmt = $this->pdo->prepare($sql);

            if ($stmt->execute($params)) {
                header("Location: " . BASE_URL . "/product/index");
            } else {
                $errorInfo = $stmt->errorInfo();
                echo "Gagal update: " . $errorInfo[2];
            }
        }
    }

    // 5. HAPUS PRODUK
    public function delete($id) {
        $seller_id = $_SESSION['user_id'];
        
        if ($_SESSION['role'] == 'superadmin') {
             $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
             $stmt->execute([$id]);
        } else {
             $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
             $stmt->execute([$id, $seller_id]);
        }
        
        header("Location: " . BASE_URL . "/product/index");
    }
}
?>