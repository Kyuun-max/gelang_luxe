<?php
// 1. Load Konfigurasi Utama
// Menggunakan __DIR__ agar path absolut dan tidak error "Not Found"
require_once __DIR__ . '/../config/config.php';

// 2. Load Class Database
require_once PROJECT_ROOT . DS . 'config' . DS . 'db.php';

// 3. Inisialisasi Koneksi (PENTING: Ini beda dari sebelumnya)
$db = new Database();
$mysqli = $db->getConnection(); 

// 4. Load Semua Controllers
// Kita gunakan PROJECT_ROOT agar path pasti benar di Windows/Linux
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'AuthController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'SuperAdminController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'ProductController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'CartController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'OrderController.php';
require_once PROJECT_ROOT . DS . 'controllers' . DS . 'AdminController.php';

// 5. Routing System
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
$urlParts = explode('/', $url);
$mainRoute = $urlParts[0];
$subRoute = $urlParts[1] ?? '';
$param = $urlParts[2] ?? null;

switch ($mainRoute) {
    case 'home':
        // Ambil produk untuk halaman depan
        $stmt = $mysqli->prepare("SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC");
        $stmt->execute();
        $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        require PROJECT_ROOT . DS . 'views' . DS . 'home.php';
        break;

    case 'auth':
        $auth = new AuthController($mysqli);
        if ($subRoute == 'login') $auth->login();
        elseif ($subRoute == 'google') $auth->loginWithGoogle(); // <--- Rute Baru
        elseif ($subRoute == 'google_callback') $auth->googleCallback(); // <--- Rute Baru
        elseif ($subRoute == 'logout') $auth->logout();
        elseif ($subRoute == 'verify2fa') $auth->verify2fa();
        elseif ($subRoute == 'register') $auth->register();
        elseif ($subRoute == 'register_seller') $auth->registerSeller();
        else $auth->login();
        break;

    case 'superadmin':
        $sa = new SuperAdminController($mysqli);
        if ($subRoute == 'dashboard') $sa->dashboard();
        elseif ($subRoute == 'users') $sa->users();
        elseif ($subRoute == 'blockUser') $sa->blockUser($param);
        elseif ($subRoute == 'unblockUser') $sa->unblockUser($param);
        else header("Location: " . BASE_URL . "/superadmin/dashboard");
        break;

    case 'admin':
        $admin = new AdminController($mysqli);
        if ($subRoute == 'dashboard') $admin->dashboard();
        else header("Location: " . BASE_URL . "/admin/dashboard");
        break;

    case 'user':
        require_once PROJECT_ROOT . DS . 'controllers' . DS . 'UserController.php';
        $userCtrl = new UserController($mysqli);
        
        if ($subRoute == 'profile') $userCtrl->profile();
        elseif ($subRoute == 'update') $userCtrl->update();
        elseif ($subRoute == 'setup2fa') $userCtrl->setup2fa();
        elseif ($subRoute == 'verify2faSetup') $userCtrl->verify2faSetup();
        elseif ($subRoute == 'disable2fa') $userCtrl->disable2fa();
        else $userCtrl->profile();
        break;

    case 'product':
        $prod = new ProductController($mysqli);
        if ($subRoute == 'index') $prod->index();
        elseif ($subRoute == 'store') $prod->store(); // <--- Bagian ini akan kita update di bawah
        elseif ($subRoute == 'delete') $prod->delete($param);
        elseif ($subRoute == 'edit') $prod->edit($param);   // Menampilkan Form
        elseif ($subRoute == 'update') $prod->update($param); // Proses Simpan Perubahan

        else $prod->index();
        break;

    case 'cart':
        $cart = new CartController($mysqli);
        if ($subRoute == 'add') $cart->add();
        elseif ($subRoute == 'remove') $cart->remove($param);
        elseif ($subRoute == 'view') $cart->view();
        else $cart->view();
        break;

    case 'order':
        $order = new OrderController($mysqli);
        if ($subRoute == 'checkout') $order->checkout();
        elseif ($subRoute == 'process') $order->process();
        elseif ($subRoute == 'success') $order->success();
        elseif ($subRoute == 'history') $order->history();
        else header("Location: " . BASE_URL);
        break;
    
    default:
        http_response_code(404);
        require PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php';
        echo "<div class='container py-5 text-center'><h1>404 Not Found</h1><p>Halaman tidak ditemukan.</p></div>";
        require PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php';
        break;
}
?>