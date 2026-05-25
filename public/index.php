<?php
// File: public/index.php

// 1. Load Konfigurasi Utama
require_once __DIR__ . '/../config/config.php';

// 2. Load Class Database dan Controller Utama yang dibutuhkan di awal
require_once PROJECT_ROOT . DS . 'config' . DS . 'db.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'AnalyticsController.php';

// 3. Inisialisasi Koneksi Database Utama (OLTP - gelangluxe)
$db = new Database();
$pdo = $db->getConnection(); // Menggunakan nama variabel $pdo agar mencerminkan driver aslinya

// 4. Load Semua Controllers Sesuai Arsitektur Project
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'AuthController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'SuperAdminController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'ProductController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'CartController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'OrderController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'AdminController.php';

// 5. Routing System (Membaca URL parameter dari .htaccess)
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
$urlParts = explode('/', $url);
$mainRoute = $urlParts[0];
$subRoute = $urlParts[1] ?? '';
$param = $urlParts[2] ?? null;

switch ($mainRoute) {
    case 'home':
        // 1. Tarik Data Seluruh Kategori untuk Tombol Filter Cepat (Menggunakan $pdo, BUKAN $this->pdo)
        $stmtCat = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
        $categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

        // 2. Logika Deteksi Penyaringan Produk Berdasarkan Kategori Aktif
        $categoryFilter = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

        if ($categoryFilter > 0) {
            // Jika user mengklik salah satu kategori, tampilkan produk kategori tersebut yang stoknya ada
            $stmt = $pdo->prepare("SELECT * FROM products WHERE stock > 0 AND category_id = ? ORDER BY created_at DESC");
            $stmt->execute([$categoryFilter]);
        } else {
            // Jika default, tampilkan seluruh produk yang siap dibeli
            $stmt = $pdo->prepare("SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC");
            $stmt->execute();
        }
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC); 

        // 3. Panggil tampilan halaman utama
        require PROJECT_ROOT . DS . 'views' . DS . 'home.php';
        break;

    case 'auth':
        $auth = new AuthController($pdo);
        if ($subRoute == 'login') $auth->login();
        elseif ($subRoute == 'google') $auth->loginWithGoogle(); 
        elseif ($subRoute == 'google_callback') $auth->googleCallback(); 
        elseif ($subRoute == 'logout') $auth->logout();
        elseif ($subRoute == 'verify2fa') $auth->verify2fa();
        elseif ($subRoute == 'register') $auth->register();
        elseif ($subRoute == 'register_seller') $auth->registerSeller();
        else $auth->login();
        break;

    case 'superadmin':
        $sa = new SuperAdminController($pdo);
        if ($subRoute == 'dashboard') $sa->dashboard();
        elseif ($subRoute == 'users') $sa->users();
        elseif ($subRoute == 'blockUser') $sa->blockUser($param);
        elseif ($subRoute == 'unblockUser') $sa->unblockUser($param);
        else header("Location: " . BASE_URL . "/superadmin/dashboard");
        break;

    case 'admin':
        $admin = new AdminController($pdo);
        if ($subRoute == 'dashboard') $admin->dashboard();
        else header("Location: " . BASE_URL . "/admin/dashboard");
        break;

    case 'user':
        require_once PROJECT_ROOT . DS . 'controllers' . DS . 'UserController.php';
        $userCtrl = new UserController($pdo);
        
        if ($subRoute == 'profile') $userCtrl->profile();
        elseif ($subRoute == 'update') $userCtrl->update();
        elseif ($subRoute == 'setup2fa') $userCtrl->setup2fa();
        elseif ($subRoute == 'verify2faSetup') $userCtrl->verify2faSetup();
        elseif ($subRoute == 'disable2fa') $userCtrl->disable2fa();
        else $userCtrl->profile();
        break;

    case 'product':
        $prod = new ProductController($pdo);
        if ($subRoute == 'index') $prod->index();
        elseif ($subRoute == 'store') $prod->store(); 
        elseif ($subRoute == 'delete') $prod->delete($param);
        elseif ($subRoute == 'edit') $prod->edit($param);   
        elseif ($subRoute == 'update') $prod->update($param); 
        else $prod->index();
        break;

    case 'cart':
        $cart = new CartController($pdo);
        if ($subRoute == 'add') $cart->add();
        elseif ($subRoute == 'remove') $cart->remove($param);
        elseif ($subRoute == 'view') $cart->view();
        else $cart->view();
        break;

    case 'order':
        $order = new OrderController($pdo);
        if ($subRoute == 'checkout') $order->checkout();
        elseif ($subRoute == 'process') $order->process();
        elseif ($subRoute == 'success') $order->success();
        elseif ($subRoute == 'history') $order->history();
        else header("Location: " . BASE_URL);
        break;

    case 'analytics':
        $analytics = new AnalyticsController($pdo);
        
        if ($subRoute == 'apiRevenueMonthly')     $analytics->apiRevenueMonthly();
        elseif ($subRoute == 'apiCategoryShare')  $analytics->apiCategoryShare(); 
        elseif ($subRoute == 'apiPaymentShare')   $analytics->apiPaymentShare();
        elseif ($subRoute == 'apiTopProducts')    $analytics->apiTopProducts();
        elseif ($subRoute == 'apiSalesByRegion')  $analytics->apiSalesByRegion();
        elseif ($subRoute == 'apiSummary')        $analytics->apiSummary();
        elseif ($subRoute == 'runETL')            $analytics->runETL();
        elseif ($subRoute == 'resetDWH')          $analytics->resetDWH(); // PERBAIKAN: Jalur Route Reset DWH Terdaftar
        else                                      $analytics->index();
        break;
    
    default:
        http_response_code(404);
        require PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php';
        echo "<div class='container py-5 text-center'><h1>404 Not Found</h1><p>Halaman tidak ditemukan.</p></div>";
        require PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php';
        break;
}