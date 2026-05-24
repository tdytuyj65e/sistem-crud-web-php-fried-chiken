<?php
include 'koneksi.php';
session_start();

/*
|--------------------------------------------------------------------------
| SESSION CART
|--------------------------------------------------------------------------
*/
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/*
|--------------------------------------------------------------------------
| ADD TO CART
|--------------------------------------------------------------------------
*/
if(isset($_POST['add_cart'])){

    $id_menu = $_POST['id_menu'];
    $nama    = $_POST['nama'];
    $harga   = $_POST['harga'];

    if(isset($_SESSION['cart'][$id_menu])){
        $_SESSION['cart'][$id_menu]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id_menu] = [
            'nama'  => $nama,
            'harga' => $harga,
            'qty'   => 1
        ];
    }

    header("Location: menu.php");
    exit;
}

$jumlah_cart = count($_SESSION['cart']);

include 'navbar.php';

/*
|--------------------------------------------------------------------------
| AMBIL DATA MENU
|--------------------------------------------------------------------------
*/
$data_menu = mysqli_query($conn, "SELECT * FROM menu");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu - Golden Chicken</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
background:
radial-gradient(circle at top, rgba(255,180,0,.12), transparent 30%),
linear-gradient(to bottom, #140b00, #000);
}

.card-hover{
transition:.4s ease;
}

.card-hover:hover{
transform:translateY(-10px);
box-shadow:0 20px 40px rgba(255,180,0,.15);
}

.glass{
background:rgba(0,0,0,.35);
backdrop-filter:blur(12px);
}
</style>
</head>

<body class="text-white">

<!-- CART ICON -->
<div class="fixed top-24 right-6 z-50">
<a href="checkout.php"
class="relative border border-yellow-500 text-yellow-400 px-4 py-3 rounded-xl hover:bg-yellow-500 hover:text-black transition">

🛒

<span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
<?= $jumlah_cart ?>
</span>

</a>
</div>

<!-- HERO -->
<section class="pt-36 pb-20 text-center">

<div class="max-w-6xl mx-auto px-6">

<div class="inline-block bg-yellow-500/10 border border-yellow-500/20 px-4 py-2 rounded-full text-yellow-300 text-sm">
Best Seller Menu
</div>

<h2 class="text-5xl font-bold mt-6">
Menu Favorit <span class="text-yellow-400">Golden Chicken</span>
</h2>

<p class="text-gray-400 mt-6 max-w-2xl mx-auto">
Nikmati ayam crispy premium dengan berbagai pilihan menu terbaik.
</p>

</div>
</section>

<!-- MENU GRID -->
<section class="pb-24">

<div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 lg:grid-cols-3 gap-8">

<?php while($menu = mysqli_fetch_assoc($data_menu)) { ?>

<?php
// ================================
// FIX GAMBAR (AMAN DI SEMUA FOLDER)
// ================================
$gambar = !empty($menu['gambar']) ? $menu['gambar'] : '';

$path1 = "uploads/".$gambar;
$path2 = "upload/".$gambar;

if(file_exists($path1)){
    $img = $path1;
} elseif(file_exists($path2)){
    $img = $path2;
} else {
    $img = "https://via.placeholder.com/400x300?text=No+Image";
}
?>

<div class="glass rounded-3xl overflow-hidden border border-yellow-500/10 card-hover">

<img src="<?= $img ?>"
class="w-full h-64 object-cover">

<div class="p-6">

<div class="flex justify-between">
<h3 class="text-xl font-bold">
<?= $menu['nama']; ?>
</h3>

<span class="text-yellow-400 font-bold">
Rp <?= number_format($menu['harga']); ?>
</span>
</div>

<p class="text-gray-400 mt-3 text-sm">
<?= $menu['deskripsi']; ?>
</p>

<p class="text-green-400 text-sm mt-2">
Stok: <?= $menu['stok']; ?>
</p>

<form method="POST">

<input type="hidden" name="id_menu" value="<?= $menu['id']; ?>">
<input type="hidden" name="nama" value="<?= $menu['nama']; ?>">
<input type="hidden" name="harga" value="<?= $menu['harga']; ?>">

<button name="add_cart"
class="mt-5 w-full bg-yellow-500 text-black py-3 rounded-xl font-bold hover:bg-yellow-400 transition">

Add to Cart

</button>

</form>

</div>
</div>

<?php } ?>

</div>
</section>

<footer class="border-t border-yellow-500/10 py-8 text-center text-gray-500">
© 2026 Golden Chicken Premium
</footer>

</body>
</html>