<?php
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'TotpHelper.php';

class UserController {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
        // Wajib Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    public function profile() {
        $id = $_SESSION['user_id'];
        
        // UPDATE QUERY: Join dengan tabel roles untuk ambil nama role
        $query = "SELECT u.*, r.name as role_name 
                  FROM users u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.id = ?";
                  
        $stmt = $this->pdo->prepare($query);
        // Menggunakan eksekusi gaya PDO (mengirimkan parameter di dalam array)
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        require PROJECT_ROOT . DS . 'views' . DS . 'user' . DS . 'profile.php';
    }

    // Update Data Diri
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $username = $_POST['username'];
            $password = $_POST['password'];

            if (!empty($password)) {
                // Update dengan Password Baru
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $this->pdo->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
                $success = $stmt->execute([$username, $hash, $id]);
            } else {
                // Update Nama Saja
                $stmt = $this->pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
                $success = $stmt->execute([$username, $id]);
            }

            if ($success) {
                $_SESSION['user'] = $username; // Update session
                header("Location: " . BASE_URL . "/user/profile?msg=updated");
            } else {
                header("Location: " . BASE_URL . "/user/profile?error=failed");
            }
        }
    }

    // Aktifkan 2FA (Step 1: Generate Secret & Show QR)
    public function setup2fa() {
        $secret = TotpHelper::generateSecret();
        // Simpan secret sementara di session (jangan di DB dulu sebelum diverifikasi)
        $_SESSION['temp_secret'] = $secret;
        
        $qrUrl = TotpHelper::getQrUrl($_SESSION['user'], $secret);
        // Kita pakai API eksternal untuk render QR Image dari URL tadi
        $qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrUrl);

        require PROJECT_ROOT . DS . 'views' . DS . 'user' . DS . 'setup_2fa.php';
    }

    // Verifikasi & Simpan 2FA (Step 2)
    public function verify2faSetup() {
        $code = $_POST['code'];
        $secret = $_SESSION['temp_secret'];

        if (TotpHelper::verify($secret, $code)) {
            // Kode Benar! Simpan ke DB
            $id = $_SESSION['user_id'];
            $stmt = $this->pdo->prepare("UPDATE users SET totp_secret = ?, is_2fa_enabled = 1 WHERE id = ?");
            $stmt->execute([$secret, $id]);

            unset($_SESSION['temp_secret']);
            header("Location: " . BASE_URL . "/user/profile?msg=2fa_enabled");
        } else {
            header("Location: " . BASE_URL . "/user/setup2fa?error=invalid_code");
        }
    }

    // Matikan 2FA
    public function disable2fa() {
        $id = $_SESSION['user_id'];
        $stmt = $this->pdo->prepare("UPDATE users SET totp_secret = NULL, is_2fa_enabled = 0 WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: " . BASE_URL . "/user/profile?msg=2fa_disabled");
    }
}
?>