<?php
// config.php
// Sesuaikan kredensial jika perlu
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'db_login';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
