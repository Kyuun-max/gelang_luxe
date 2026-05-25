<?php
// File: controllers/SuperAdminController.php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class SuperAdminController {
    private $mysqli; // Menampung objek koneksi berbasis PDO

    public function __construct($db) {
        $this->mysqli = $db;
        // Pastikan hanya Superadmin yang bisa akses
        AuthHelper::requireRole('superadmin'); 
    }

    public function dashboard() {
        // 1. Ambil Logs System (10 Terakhir) - PDO
        $logs_res = $this->mysqli->query("SELECT * FROM system_logs ORDER BY created_at DESC LIMIT 10");
        $logs = $logs_res->fetchAll(PDO::FETCH_ASSOC);

        // 2. Ambil Semua User untuk Keperluan Counter Statistik dan Intelephense View - PDO
        $all_user_query = "
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id 
            ORDER BY u.created_at DESC
        ";
        $all_users_res = $this->mysqli->query($all_user_query);
        $users = $all_users_res->fetchAll(PDO::FETCH_ASSOC);

        // 3. Hitung Statistik Riil dari Database
        $stats['users'] = count($users);
        
        $prod_count_res = $this->mysqli->query("SELECT COUNT(*) as c FROM products");
        $stats['products'] = $prod_count_res->fetch(PDO::FETCH_ASSOC)['c'];

        // Kirim semua variabel ($logs, $stats, $users) ke View
        require PROJECT_ROOT . DS . 'views' . DS . 'superadmin' . DS . 'dashboard.php';
    }

    public function users() {
        // Halaman Manajemen User Lengkap
        $my_id = $_SESSION['user_id'];
        
        // Ambil semua user kecuali diri sendiri - PDO
        $query = "
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id 
            WHERE u.id != ?
            ORDER BY u.created_at DESC
        ";
        $stmt = $this->mysqli->prepare($query);
        $stmt->execute([$my_id]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require PROJECT_ROOT . DS . 'views' . DS . 'superadmin' . DS . 'users.php';
    }

    public function blockUser($id) {
        // Block user selama 100 tahun - PDO
        $stmt = $this->mysqli->prepare("UPDATE users SET is_blocked_until = DATE_ADD(NOW(), INTERVAL 100 YEAR) WHERE id = ?");
        $stmt->execute([$id]);
        
        $this->logAction("Memblokir user ID: $id");
        header("Location: " . BASE_URL . "/superadmin/users");
        exit;
    }

    public function unblockUser($id) {
        // Buka blokir - PDO
        $stmt = $this->mysqli->prepare("UPDATE users SET is_blocked_until = NULL, failed_attempts = 0 WHERE id = ?");
        $stmt->execute([$id]);
        
        $this->logAction("Membuka blokir user ID: $id");
        header("Location: " . BASE_URL . "/superadmin/users");
        exit;
    }

    // Helper untuk catat log ke database gelangluxe - PDO
    private function logAction($action) {
        $uid = $_SESSION['user_id'];
        $ip = $_SERVER['REMOTE_ADDR'];
        
        $stmt = $this->mysqli->prepare("INSERT INTO system_logs (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$uid, $action, $ip]);
    }
}
?>