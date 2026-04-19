<?php
// File: public/reset_admin.php
require_once '../config/config.php';
require_once '../config/db.php'; // Atau database.php jika sudah diubah

$db = new Database();
$mysqli = $db->getConnection();

$email = "owner@gelangluxe.id";
$pass  = "admin123"; // Password yang Anda inginkan
$hash  = password_hash($pass, PASSWORD_BCRYPT);

// Hapus user lama jika ada
$mysqli->query("DELETE FROM users WHERE email = '$email'");

// Buat User Baru
$stmt = $mysqli->prepare("INSERT INTO users (role_id, username, email, password) VALUES (1, 'SuperOwner', ?, ?)");
$stmt->bind_param("ss", $email, $hash);

if ($stmt->execute()) {
    echo "<h1>Berhasil!</h1>";
    echo "<p>User Admin dibuat.</p>";
    echo "Email: <b>$email</b><br>";
    echo "Password: <b>$pass</b><br>";
    echo "<br><a href='".BASE_URL."/auth/login'>Login Sekarang</a>";
} else {
    echo "Gagal: " . $stmt->error;
}
?>