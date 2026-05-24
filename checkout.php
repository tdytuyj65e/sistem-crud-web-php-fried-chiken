<?php
session_start();

include 'koneksi.php';
include 'navbar.php';

/*
|--------------------------------------------------------------------------
| SESSION CART
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/*
|--------------------------------------------------------------------------
| PROSES CHECKOUT (LANGSUNG SELESAI)
|--------------------------------------------------------------------------
*/
if (isset($_POST['checkout'])) {

    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $wa     = mysqli_real_escape_string($conn, $_POST['wa']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $metode = mysqli_real_escape_string($conn, $_POST['pay']);

    $total = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total += $item['harga'] * $item['qty'];
    }

    // user id (sementara)
    $user_id = $_SESSION['user_id'] ?? 1;

    /*
    |----------------------------------------
    | SIMPAN ORDER (LANGSUNG SELESAI)
    |----------------------------------------
    */
    mysqli_query($conn, "
        INSERT INTO orders (user_id, total_harga, status)
        VALUES ('$user_id', '$total', 'selesai')
    ");

    $order_id = mysqli_insert_id($conn);

    /*
    |----------------------------------------
    | SIMPAN DETAIL ORDER
    |----------------------------------------
    */
    foreach ($_SESSION['cart'] as $id_menu => $item) {

        mysqli_query($conn, "
            INSERT INTO order_items (order_id, menu_id, jumlah)
            VALUES ('$order_id', '$id_menu', '".$item['qty']."')
        ");
    }

    // kosongkan cart
    $_SESSION['cart'] = [];

    /*
    |----------------------------------------
    | REDIRECT SUKSES (TANPA WHATSAPP)
    |----------------------------------------
    */
    echo "<script>
        alert('Checkout berhasil! Pesanan sudah selesai.');
        window.location.href = 'index.php';
    </script>";

    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - GoldenChicken</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
    background:
    radial-gradient(circle at top, rgba(255,200,0,.12), transparent 30%),
    #05060a;
}

.glass{
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.08);
}

.input{
    background: rgba(0,0,0,.35);
    border: 1px solid rgba(255,255,255,.08);
}

.input:focus{
    outline: none;
    border-color: #facc15;
    box-shadow: 0 0 0 2px rgba(250,204,21,.2);
}

</style>

</head>

<body class="text-white">

<form method="POST">

<!-- SPACE AGAR TIDAK NABRAK NAVBAR -->
<main class="max-w-6xl mx-auto pt-28 p-4 grid lg:grid-cols-3 gap-6">

<!-- ================================================= -->
<!-- FORM CHECKOUT -->
<!-- ================================================= -->

<section class="lg:col-span-1 space-y-5">

<div class="glass rounded-3xl p-5">

<h2 class="text-xl font-bold text-yellow-400 mb-5">
Data Pembeli
</h2>

<div class="space-y-4">

<input 
type="text"
name="nama"
required
placeholder="Nama Lengkap"
class="input w-full p-4 rounded-2xl"
>

<input 
type="text"
name="wa"
required
placeholder="Nomor WhatsApp"
class="input w-full p-4 rounded-2xl"
>

<textarea
name="alamat"
required
placeholder="Alamat Lengkap"
rows="4"
class="input w-full p-4 rounded-2xl resize-none"
></textarea>

</div>

</div>

<!-- PEMBAYARAN -->
<div class="glass rounded-3xl p-5">

<h2 class="text-xl font-bold text-yellow-400 mb-5">
Metode Pembayaran
</h2>

<div class="space-y-3">

<label class="flex items-center gap-3 bg-black/20 p-4 rounded-2xl cursor-pointer hover:border-yellow-400 border border-transparent transition">

<input type="radio" name="pay" value="COD" checked>

<div>
<p class="font-semibold">COD</p>
<p class="text-sm text-gray-400">
Bayar di tempat
</p>
</div>

</label>

<label class="flex items-center gap-3 bg-black/20 p-4 rounded-2xl cursor-pointer hover:border-yellow-400 border border-transparent transition">

<input type="radio" name="pay" value="Transfer">

<div>
<p class="font-semibold">Transfer Bank</p>
<p class="text-sm text-gray-400">
BCA / DANA / OVO
</p>
</div>

</label>

<label class="flex items-center gap-3 bg-black/20 p-4 rounded-2xl cursor-pointer hover:border-yellow-400 border border-transparent transition">

<input type="radio" name="pay" value="QRIS">

<div>
<p class="font-semibold">QRIS</p>
<p class="text-sm text-gray-400">
Scan QR pembayaran
</p>
</div>

</label>

</div>

</div>

</section>

<!-- ================================================= -->
<!-- RINGKASAN PESANAN -->
<!-- ================================================= -->

<section class="lg:col-span-2">

<div class="glass rounded-3xl p-6">

<div class="flex items-center justify-between mb-6">

<h2 class="text-2xl font-bold text-yellow-400">
Ringkasan Pesanan
</h2>

<div class="bg-yellow-400/10 text-yellow-400 px-4 py-2 rounded-xl text-sm">
Checkout
</div>

</div>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) :

foreach ($_SESSION['cart'] as $item):

$subtotal = $item['harga'] * $item['qty'];
$total += $subtotal;
?>

<!-- ITEM -->
<div class="bg-black/30 border border-white/5 rounded-2xl p-4 mb-4">

<div class="flex justify-between items-start">

<div>

<h3 class="font-bold text-lg">
<?= $item['nama']; ?>
</h3>

<p class="text-sm text-gray-400 mt-1">
<?= $item['qty']; ?> x Rp <?= number_format($item['harga']); ?>
</p>

</div>

<div class="text-right">

<p class="text-yellow-400 font-bold text-lg">
Rp <?= number_format($subtotal); ?>
</p>

</div>

</div>

</div>

<?php
endforeach;
else:
?>

<div class="bg-black/20 border border-dashed border-white/10 rounded-2xl p-10 text-center">

<p class="text-gray-400 text-lg">
Keranjang masih kosong
</p>

<p class="text-sm text-gray-500 mt-2">
Silakan pilih menu terlebih dahulu
</p>

</div>

<?php endif; ?>

<!-- TOTAL -->
<div class="border-t border-white/10 mt-6 pt-6">

<div class="flex justify-between items-center mb-6">

<div>

<p class="text-gray-400">
Total Pembayaran
</p>

<h2 class="text-3xl font-bold text-yellow-400">
Rp <?= number_format($total); ?>
</h2>

</div>

<div class="text-right text-sm text-gray-400">
<p>Termasuk pajak</p>
<p>Biaya layanan gratis</p>
</div>

</div>

<button
name="checkout"
class="w-full bg-yellow-400 hover:bg-yellow-300 text-black font-bold py-4 rounded-2xl transition duration-300 hover:scale-[1.01]"
>

🛒 Bayar Sekarang

</button>

<p class="text-center text-sm text-gray-500 mt-3">
Pesanan akan dikirim ke WhatsApp admin
</p>

</div>

</div>

</section>

</main>

</form>

</body>
</html>