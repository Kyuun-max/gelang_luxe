<?php
// File: config/db.php

class Database {
    private $oltp_conn = null;
    private $olap_conn = null;

    public function __construct() {
        if (!defined('DB_HOST')) {
            require_once __DIR__ . '/config.php';
        }
    }

    /**
     * Membuka koneksi ke Database Transaksional (OLTP)
     */
    public function getOLTPConnection() {
        if ($this->oltp_conn === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                $this->oltp_conn = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                $this->logAndDie($e->getMessage());
            }
        }
        return $this->oltp_conn;
    }

    /**
     * Membuka koneksi ke Database Data Warehouse (OLAP)
     */
    public function getOLAPConnection() {
        if ($this->olap_conn === null) {
            try {
                $dsn = "mysql:host=" . DWH_HOST . ";dbname=" . DWH_NAME . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                $this->olap_conn = new PDO($dsn, DWH_USER, DWH_PASS, $options);
            } catch (PDOException $e) {
                $this->logAndDie($e->getMessage());
            }
        }
        return $this->olap_conn;
    }

    private $conn;
    public function getConnection() {
         return $this->getOLTPConnection();
    }

    private function logAndDie($error_message) {
        if (defined('LOG_FILE')) {
            error_log("Database Connection Error: " . $error_message, 3, LOG_FILE);
        } else {
            error_log("Database Connection Error: " . $error_message);
        }
        die("<h1>Maaf, Server Sedang Sibuk.</h1><p>Kami sedang mengalami gangguan koneksi database. Silakan coba beberapa saat lagi.</p>");
    }
}