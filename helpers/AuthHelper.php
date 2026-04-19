<?php
class AuthHelper {
    
    // --- KONFIGURASI KEAMANAN LOGIN ---
    const MAX_ATTEMPTS = 5;
    const BLOCK_DURATION = 30; // Detik

    // 1. CEK RATE LIMIT (Untuk Mencegah Brute Force)
    public static function checkRateLimit($email, $mysqli) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $time_limit = time() - self::BLOCK_DURATION;

        // Hitung berapa kali gagal dalam 30 detik terakhir
        $stmt = $mysqli->prepare("SELECT COUNT(*) as total FROM login_attempts WHERE (email = ? OR ip_address = ?) AND attempt_time > ?");
        $stmt->bind_param("ssi", $email, $ip, $time_limit);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        $failed_attempts = $result['total'];

        if ($failed_attempts >= self::MAX_ATTEMPTS) {
            return "Terlalu banyak percobaan gagal. Silakan tunggu " . self::BLOCK_DURATION . " detik.";
        }

        return true; 
    }

    // 2. CATAT KEGAGALAN LOGIN
    public static function recordFailure($email, $mysqli) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $time = time();

        $stmt = $mysqli->prepare("INSERT INTO login_attempts (ip_address, email, attempt_time) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $ip, $email, $time);
        $stmt->execute();
    }

    // 3. RESET KEGAGALAN (Jika Login Sukses)
    public static function resetFailure($email, $mysqli) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = $mysqli->prepare("DELETE FROM login_attempts WHERE email = ? OR ip_address = ?");
        $stmt->bind_param("ss", $email, $ip);
        $stmt->execute();
    }

    // --- FUNGSI BARU (YANG TADI ERROR) ---
    // 4. CEK ROLE USER (ADMIN/SUPERADMIN)
    public static function requireRole($requiredRole) {
        // Pastikan session aktif
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // A. Cek apakah sudah login?
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }

        // B. Cek apakah role sesuai?
        $myRole = $_SESSION['role'];

        // Jika role tidak sama, DAN bukan superadmin (Superadmin boleh akses semua)
        if ($myRole !== $requiredRole && $myRole !== 'superadmin') {
            // Tendang ke Home
            header("Location: " . BASE_URL . "/home");
            exit;
        }
    }
}
?>