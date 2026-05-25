<?php
// File: controllers/AuthController.php

// Pastikan path helper benar dan gunakan require_once
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'AuthHelper.php';
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'CsrfHelper.php';
require_once PROJECT_ROOT . DS . 'helpers' . DS . 'TotpHelper.php'; 
require_once PROJECT_ROOT . DS . 'vendor' . DS . 'autoload.php'; 

class AuthController {
    private $mysqli; // Variabel penampung objek koneksi PDO

    public function __construct($db) {
        $this->mysqli = $db;
    }

    // --- 1. FITUR LOGIN BIASA ---
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfHelper::verify(); 
            $email = $_POST['email'];
            $pass  = $_POST['password'];

            // 1. CEK RATE LIMIT
            $checkSecurity = AuthHelper::checkRateLimit($email, $this->mysqli);
            if ($checkSecurity !== true) {
                $error = $checkSecurity;
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'login.php';
                return; 
            }

            // 2. PROSES LOGIN NORMAL (PDO)
            $stmt = $this->mysqli->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($pass, $user['password'])) {
                // LOGIN SUKSES
                AuthHelper::resetFailure($email, $this->mysqli); 
                
                $this->setSession($user);
                
                if ($user['is_2fa_enabled']) {
                    $_SESSION['2fa_pending'] = true;
                    header("Location: " . BASE_URL . "/auth/verify2fa");
                    exit;
                }

                $this->redirectBasedOnRole($user['role_name']);
                exit;

            } else {
                // LOGIN GAGAL
                AuthHelper::recordFailure($email, $this->mysqli);
                
                $error = "Email atau Password salah.";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'login.php';
            }
        } else {
            require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'login.php';
        }
    }

    // --- 2. FITUR LOGIN DENGAN GOOGLE ---
    public function loginWithGoogle() {
        $client = new Google_Client();
        $client->setClientId(GOOGLE_CLIENT_ID);
        $client->setClientSecret(GOOGLE_CLIENT_SECRET);
        $client->setRedirectUri(GOOGLE_REDIRECT_URL);
        $client->addScope("email");
        $client->addScope("profile");

        $loginUrl = $client->createAuthUrl();
        header("Location: " . $loginUrl);
        exit;
    }

    public function googleCallback() {
        $client = new Google_Client();
        $client->setClientId(GOOGLE_CLIENT_ID);
        $client->setClientSecret(GOOGLE_CLIENT_SECRET);
        $client->setRedirectUri(GOOGLE_REDIRECT_URL);

        if (isset($_GET['code'])) {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            
            if (!isset($token['error'])) {
                $client->setAccessToken($token['access_token']);
                
                $google_oauth = new Google_Service_Oauth2($client);
                $google_account_info = $google_oauth->userinfo->get();
                
                $email = $google_account_info->email;
                $name  = $google_account_info->name;
                $g_id  = $google_account_info->id;

                // Cek Database menggunakan PDO
                $stmt = $this->mysqli->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    if (empty($user['google_id'])) {
                        $upd = $this->mysqli->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                        $upd->execute([$g_id, $user['id']]);
                    }
                    
                    $this->setSession($user);
                    $this->redirectBasedOnRole($user['role_name']);

                } else {
                    // USER BARU: Register Otomatis (PDO)
                    $dummy_pass = password_hash(bin2hex(random_bytes(10)), PASSWORD_BCRYPT); 
                    
                    $ins = $this->mysqli->prepare("INSERT INTO users (username, email, password, google_id, role_id) VALUES (?, ?, ?, ?, 3)");
                    
                    if ($ins->execute([$name, $email, $dummy_pass, $g_id])) {
                        $_SESSION['user_id'] = $this->mysqli->lastInsertId();
                        $_SESSION['user']    = $name;
                        $_SESSION['role']    = 'user';

                        header("Location: " . BASE_URL . "/home");
                    } else {
                        die("Gagal membuat user baru.");
                    }
                }
                exit;

            } else {
                header("Location: " . BASE_URL . "/auth/login?error=google_failed");
                exit;
            }
        }
    }

    // --- 3. FITUR REGISTER ---
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email    = $_POST['email'];
            $password = $_POST['password'];

            // Cek Email Kembar (PDO)
            $check = $this->mysqli->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = "Email sudah terdaftar!";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register.php';
                return;
            }

            // Hash & Insert (PDO)
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->mysqli->prepare("INSERT INTO users (role_id, username, email, password) VALUES (3, ?, ?, ?)");

            if ($stmt->execute([$username, $email, $hashed_pass])) {
                header("Location: " . BASE_URL . "/auth/login?msg=registered");
            } else {
                $error = "Gagal mendaftar.";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register.php';
            }
        } else {
            require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register.php';
        }
    }

    // --- FITUR REGISTER KHUSUS PENJUAL ---
    public function registerSeller() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username   = $_POST['username']; 
            $store_name = $_POST['store_name']; 
            $email      = $_POST['email'];
            $password   = $_POST['password'];

            // Cek Email Kembar (PDO)
            $check = $this->mysqli->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = "Email sudah terdaftar!";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register_seller.php';
                return;
            }

            // Hash & Insert (PDO)
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->mysqli->prepare("INSERT INTO users (role_id, username, store_name, email, password) VALUES (2, ?, ?, ?, ?)");

            if ($stmt->execute([$username, $store_name, $email, $hashed_pass])) {
                header("Location: " . BASE_URL . "/auth/login?msg=seller_registered");
            } else {
                $error = "Gagal mendaftar.";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register_seller.php';
            }
        } else {
            require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . 'register_seller.php';
        }
    }

    // --- 4. FITUR 2FA ---
    public function verify2fa() {
        if (!isset($_SESSION['2fa_pending'])) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['totp_code'];
            $user_id = $_SESSION['user_id'];

            // Menggunakan PDO
            $stmt = $this->mysqli->prepare("SELECT totp_secret, r.name as role_name FROM users JOIN roles r ON users.role_id = r.id WHERE users.id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (TotpHelper::verify($user['totp_secret'], $code)) {
                unset($_SESSION['2fa_pending']);
                $this->redirectBasedOnRole($user['role_name']); 
                exit;
            } else {
                $error = "Kode salah.";
                require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . '2fa.php';
            }
        } else {
            require PROJECT_ROOT . DS . 'views' . DS . 'auth' . DS . '2fa.php';
        }
    }

    // --- 5. FITUR LOGOUT ---
    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "/auth/login");
    }

    // --- HELPER INTERNAL CLASS ---
    private function setSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = $user['username'];
        $_SESSION['role']    = $user['role_name'];
    }

    private function redirectBasedOnRole($roleName) {
        if ($roleName === 'superadmin') {
            header("Location: " . BASE_URL . "/superadmin/dashboard");
        } elseif ($roleName === 'admin') {
            header("Location: " . BASE_URL . "/admin/dashboard");
        } else {
            header("Location: " . BASE_URL . "/home");
        }
    }
}
?>