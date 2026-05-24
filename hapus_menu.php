<?php
session_start();
include 'koneksi.php';

/*
|--------------------------------------------------------------------------
| CEK ADMIN
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI ID
|--------------------------------------------------------------------------
*/
if (!isset($_GET['id'])) {
    echo "<script>
        alert('ID tidak ditemukan!');
        window.location.href = 'menu.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| CEK GAMBAR (OPSIONAL HAPUS FILE)
|--------------------------------------------------------------------------
*/
$result = mysqli_query($conn, "SELECT gambar FROM menu WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if ($data && !empty($data['gambar'])) {
    $path = "uploads/" . $data['gambar'];

    if (file_exists($path)) {
        unlink($path); // hapus file gambar
    }
}

/*
|--------------------------------------------------------------------------
| HAPUS DATA MENU
|--------------------------------------------------------------------------
*/
$hapus = mysqli_query($conn, "DELETE FROM menu WHERE id='$id'");

if ($hapus) {
    echo "<script>
        alert('Menu berhasil dihapus!');
        window.location.href = 'menu.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus menu!');
        window.location.href = 'menu.php';
    </script>";
}
?>
