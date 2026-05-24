<?php
session_start();
include 'koneksi.php';

/*
|--------------------------------------------------------------------------
| CEK LOGIN ADMIN
|--------------------------------------------------------------------------
*/
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/
$totalMenu = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM menu")
)['total'];

$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM orders")
)['total'];

$totalUsers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM users")
)['total'];

$totalPembayaran = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM pembayaran")
)['total'];

/*
|--------------------------------------------------------------------------
| TOTAL PENDAPATAN
|--------------------------------------------------------------------------
*/
$pendapatan = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(total_harga) as total
    FROM orders
    WHERE status='selesai'
"));

$totalPendapatan = $pendapatan['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| ORDER TERBARU
|--------------------------------------------------------------------------
*/
$orderTerbaru = mysqli_query($conn,"
    SELECT orders.*, users.nama
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            background:#0f172a;
        }

        .card{
            background: rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="text-white">

<div class="flex min-h-screen">

    <!-- SIDEBAR (1X INCLUDE SAJA) -->
    <aside class="w-64">
        <?php include 'navbaradmin.php'; ?>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-6 md:p-10 overflow-hidden">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Dashboard Admin</h1>
            <p class="text-gray-400 mt-2">
                Selamat datang di panel admin Golden Chicken
            </p>
        </div>

        <!-- CARD -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <div class="card rounded-3xl p-6">
                <p class="text-gray-400">Total Menu</p>
                <h2 class="text-4xl font-bold mt-2"><?= $totalMenu ?></h2>
            </div>

            <div class="card rounded-3xl p-6">
                <p class="text-gray-400">Total Order</p>
                <h2 class="text-4xl font-bold mt-2"><?= $totalOrders ?></h2>
            </div>

            <div class="card rounded-3xl p-6">
                <p class="text-gray-400">Total Users</p>
                <h2 class="text-4xl font-bold mt-2"><?= $totalUsers ?></h2>
            </div>

            <div class="card rounded-3xl p-6">
                <p class="text-gray-400">Pembayaran</p>
                <h2 class="text-4xl font-bold mt-2"><?= $totalPembayaran ?></h2>
            </div>

        </div>

        <!-- TOTAL PENDAPATAN -->
        <div class="mt-8 card rounded-3xl p-8">
            <p class="text-gray-400 text-lg">Total Pendapatan</p>
            <h2 class="text-5xl font-bold text-yellow-400 mt-4">
                Rp <?= number_format($totalPendapatan,0,',','.') ?>
            </h2>
        </div>

        <!-- ORDER TERBARU -->
        <div class="mt-8 card rounded-3xl p-6 overflow-x-auto">

            <h2 class="text-2xl font-bold mb-6">Order Terbaru</h2>

            <table class="w-full text-left">

                <thead>
                    <tr class="border-b border-gray-700 text-gray-400">
                        <th class="pb-4">ID</th>
                        <th class="pb-4">Customer</th>
                        <th class="pb-4">Total</th>
                        <th class="pb-4">Status</th>
                        <th class="pb-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($orderTerbaru)) : ?>

                    <tr class="border-b border-gray-800 hover:bg-white/5 transition">

                        <td class="py-4">#<?= $row['id'] ?></td>
                        <td class="py-4"><?= $row['nama'] ?></td>
                        <td class="py-4 text-yellow-400 font-semibold">
                            Rp <?= number_format($row['total_harga'],0,',','.') ?>
                        </td>

                        <td class="py-4">
                            <?php
                            if($row['status'] == 'selesai'){
                                echo "<span class='bg-green-500/20 text-green-400 px-4 py-2 rounded-xl'>Selesai</span>";
                            }elseif($row['status'] == 'diproses'){
                                echo "<span class='bg-blue-500/20 text-blue-400 px-4 py-2 rounded-xl'>Diproses</span>";
                            }elseif($row['status'] == 'batal'){
                                echo "<span class='bg-red-500/20 text-red-400 px-4 py-2 rounded-xl'>Batal</span>";
                            }else{
                                echo "<span class='bg-yellow-500/20 text-yellow-400 px-4 py-2 rounded-xl'>Pending</span>";
                            }
                            ?>
                        </td>

                        <td class="py-4 text-gray-400">
                            <?= $row['created_at'] ?>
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