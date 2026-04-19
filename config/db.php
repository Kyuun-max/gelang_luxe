<?php
// File: config/database.php

class Database {
    // Properti untuk menyimpan koneksi
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Pastikan Konstanta dari config.php terbaca
            // Jika file ini dipanggil terpisah, pastikan config.php di-load
            if (!defined('DB_HOST')) {
                require_once __DIR__ . '/config.php';
            }

            // 1. Aktifkan Error Reporting Strict untuk MySQLi
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            // 2. Buat Koneksi Baru
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            // 3. Set Charset UTF8mb4 (Penting untuk keamanan & emoji)
            $this->conn->set_charset("utf8mb4");

        } catch(Exception $e) {
            // Log error di server (jangan tampilkan detail ke user)
            // Pastikan folder 'logs' ada sesuai config.php
            if (defined('LOG_FILE')) {
                error_log("Database Connection Error: " . $e->getMessage(), 3, LOG_FILE);
            } else {
                error_log("Database Connection Error: " . $e->getMessage());
            }

            // Tampilkan pesan user-friendly
            die("<h1>Maaf, Server Sedang Sibuk.</h1><p>Kami sedang mengalami gangguan koneksi database. Silakan coba beberapa saat lagi.</p>");
        }

        return $this->conn;
    }
}
?>