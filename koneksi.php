<?php
// ===================================
// KONFIGURASI DATABASE
// ===================================
$host     = "localhost";
$username = "root";
$password = "";
$database = "golden_chicken";

// ===================================
// MEMBUAT KONEKSI
// ===================================
$conn = mysqli_connect($host, $username, $password, $database);

// ===================================
// CEK KONEKSI
// ===================================
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// echo "Koneksi berhasil!";
?>