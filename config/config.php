<?php
// File: config/config.php

// 1. SETTING LINGKUNGAN (ENVIRONMENT)
// 'development' = Tampilkan error di layar (cocok untuk coding)
// 'production'  = Sembunyikan error, simpan di log (cocok saat live)
if (!defined('APP_ENV')) define('APP_ENV', 'development'); 

// 2. CEK SESSION
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    // Aktifkan cookie_secure hanya jika HTTPS aktif
    ini_set('session.cookie_secure', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'));
    session_start();
}

// 3. PATH SYSTEM (DIRECTORY)
// PROJECT_ROOT = C:\xampp\htdocs\GelangLuxe
if (!defined('PROJECT_ROOT')) define('PROJECT_ROOT', dirname(__DIR__));

// DS = Directory Separator (\ untuk Windows, / untuk Linux)
if (!defined('DS')) define('DS', DIRECTORY_SEPARATOR);

// 4. URL CONFIGURATION
if (!defined('SITE_NAME')) define('SITE_NAME', 'GelangLuxe.id');

// Deteksi Protokol & Host
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

// BASE_URL (Pastikan sesuai dengan Virtual Host Anda)
if (!defined('BASE_URL')) define('BASE_URL', 'http://gelangluxe.com');

// 5. DATABASE CREDENTIALS
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'gelangluxe');

// Database Data Warehouse (OLAP) - TAMBAHAN BARU
if (!defined('DWH_HOST')) define('DWH_HOST', 'localhost');
if (!defined('DWH_USER')) define('DWH_USER', 'root');
if (!defined('DWH_PASS')) define('DWH_PASS', '');
if (!defined('DWH_NAME')) define('DWH_NAME', 'gelangluxe_dwh');

// 6. KONFIGURASI UPLOAD FILE
// Path Fisik: C:\xampp\htdocs\GelangLuxe\public\uploads\
if (!defined('UPLOAD_PATH')) define('UPLOAD_PATH', PROJECT_ROOT . DS . 'public' . DS . 'uploads' . DS);

// Buat folder upload otomatis jika belum ada
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0755, true);
}

// Batas Ukuran (2MB) & Tipe File
if (!defined('MAX_FILE_SIZE')) define('MAX_FILE_SIZE', 2 * 1024 * 1024);
if (!defined('ALLOWED_EXTENSIONS')) define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// 7. KEAMANAN LOGIN
if (!defined('MAX_LOGIN_ATTEMPTS')) define('MAX_LOGIN_ATTEMPTS', 5);
if (!defined('LOCKOUT_TIME')) define('LOCKOUT_TIME', 60); 

// 8. ERROR HANDLING & LOGGING
date_default_timezone_set('Asia/Jakarta');

$logDir = PROJECT_ROOT . DS . 'logs';
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}
if (!defined('LOG_FILE')) define('LOG_FILE', $logDir . DS . 'error.log');

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOG_FILE);
}

// 9. HEADER KEAMANAN
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");

// 10. KONFIGURASI MIDTRANS (SANDBOX)
// PENTING: Jika key ini masih error 401, silakan generate key baru di Dashboard Midtrans
if (!defined('MIDTRANS_SERVER_KEY')) define('MIDTRANS_SERVER_KEY', 'Mid-server-NOYpFhXDa0DKGQktBgXsrz-o'); 
if (!defined('MIDTRANS_CLIENT_KEY')) define('MIDTRANS_CLIENT_KEY', 'Mid-client-TCFarUCJhwH3FitE');
if (!defined('MIDTRANS_IS_PRODUCTION')) define('MIDTRANS_IS_PRODUCTION', true); 

// 11. KONFIGURASI GOOGLE OAUTH (BARU)
// Dapatkan Client ID & Secret dari: https://console.cloud.google.com/
// Ganti string di bawah ini dengan Key asli dari Google Console Anda
if (!defined('GOOGLE_CLIENT_ID')) define('GOOGLE_CLIENT_ID', '17896369142-biqc97vjtom4clss9erlfgsjn7dlflod.apps.googleusercontent.com');
if (!defined('GOOGLE_CLIENT_SECRET')) define('GOOGLE_CLIENT_SECRET', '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');

// URL Callback (Harus sama persis dengan yang didaftarkan di Google Console)
if (!defined('GOOGLE_REDIRECT_URL')) define('GOOGLE_REDIRECT_URL', 'http://gelangluxe.com/auth/google_callback');

?>