<?php
// db_connect.php - koneksi mysqli sederhana
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rental_kamera';

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
    die("Gagal terhubung ke database: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

// Mulai session untuk flash message
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
