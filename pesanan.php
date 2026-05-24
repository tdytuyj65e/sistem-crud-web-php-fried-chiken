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
| AMBIL DATA ORDER
|--------------------------------------------------------------------------
*/
$orders = mysqli_query($conn, "
    SELECT orders.*, users.nama
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pesanan</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: #0f172a;
}

.card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}
</style>
</head>

<body class="text-white">

<div class="flex min-h-screen">

<!-- SIDEBAR -->
<aside class="w-64">
    <?php include 'navbaradmin.php'; ?>
</aside>

<!-- CONTENT -->
<main class="flex-1 p-6 md:p-10">

<!-- HEADER -->
<div class="mb-6">
    <h1 class="text-3xl font-bold">Data Pesanan</h1>
    <p class="text-gray-400">Daftar semua pesanan pelanggan</p>
</div>

<!-- TABLE -->
<div class="card rounded-3xl p-6 overflow-x-auto">

<table class="w-full text-left">

<thead>
<tr class="border-b border-gray-700 text-gray-400">
    <th class="pb-4">ID</th>
    <th class="pb-4">Customer</th>
    <th class="pb-4">Total</th>
    <th class="pb-4">Tanggal</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($orders)) : ?>

<tr class="border-b border-gray-800 hover:bg-white/5 transition">

    <td class="py-4">
        #<?= $row['id'] ?>
    </td>

    <td class="py-4 font-semibold">
        <?= $row['nama'] ?? 'Guest' ?>
    </td>

    <td class="py-4 text-yellow-400 font-bold">
        Rp <?= number_format($row['total_harga'],0,',','.') ?>
    </td>

    <td class="py-4 text-gray-400">
        <?= $row['created_at'] ?? '-' ?>
    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</main>
</div>

</body>
</html>