<?php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';

class SuperAdminController {
    private $mysqli;

    public function __construct($db) {
        $this->mysqli = $db;
        // Pastikan hanya Superadmin yang bisa akses
        AuthHelper::requireRole('superadmin'); 
    }

    public function dashboard() {
        // 1. Ambil Logs System (10 Terakhir)
        // Kita ambil kolom 'action' ATAU 'activity' tergantung struktur DB Anda
        // Untuk aman, kita select * saja
        $logs_res = $this->mysqli->query("SELECT * FROM system_logs ORDER BY created_at DESC LIMIT 10");
        $logs = $logs_res->fetch_all(MYSQLI_ASSOC);

        // 2. Hitung Statistik (Angka Total)
        $stats['users'] = $this->mysqli->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
        $stats['products'] = $this->mysqli->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];

        // 3. Ambil Daftar User Terbaru (INI YANG SEBELUMNYA KURANG)
        // Kita ambil 5 user terakhir beserta nama role-nya
        $user_query = "
            SELECT u.*, r.name as role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            ORDER BY u.created_at DESC 
            LIMIT 5
        ";
        $users_res = $this->mysqli->query($user_query);
        $users = $users_res->fetch_all(MYSQLI_ASSOC);

        // Kirim semua variabel ($logs, $stats, $users) ke View
        require PROJECT_ROOT . DS . 'views' . DS . 'superadmin' . DS . 'dashboard.php';
    }

    public function users() {
        // Halaman Manajemen User Lengkap
        $my_id = $_SESSION['user_id'];
        
        // Ambil semua user kecuali diri sendiri
        $query = "
            SELECT u.*, r.name as role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.id != ?
            ORDER BY u.created_at DESC
        ";
        $stmt = $this->mysqli->prepare($query);
        $stmt->bind_param("i", $my_id);
        $stmt->execute();
        $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        require PROJECT_ROOT . DS . 'views' . DS . 'superadmin' . DS . 'users.php';
    }

    public function blockUser($id) {
        // Block user selama 100 tahun
        $stmt = $this->mysqli->prepare("UPDATE users SET is_blocked_until = DATE_ADD(NOW(), INTERVAL 100 YEAR) WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $this->logAction("Memblokir user ID: $id");
        header("Location: " . BASE_URL . "/superadmin/users");
    }

    public function unblockUser($id) {
        // Buka blokir
        $stmt = $this->mysqli->prepare("UPDATE users SET is_blocked_until = NULL, failed_attempts = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $this->logAction("Membuka blokir user ID: $id");
        header("Location: " . BASE_URL . "/superadmin/users");
    }

    // Helper untuk catat log
    private function logAction($action) {
        $uid = $_SESSION['user_id'];
        $ip = $_SERVER['REMOTE_ADDR'];
        
        // Cek nama kolom di DB (action atau activity)
        // Kita coba insert ke 'action' dulu, sesuaikan dengan DB Anda
        // Jika error kolom, ubah query di bawah jadi 'activity'
        $stmt = $this->mysqli->prepare("INSERT INTO system_logs (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $uid, $action, $ip);
        $stmt->execute();
    }
}
?>