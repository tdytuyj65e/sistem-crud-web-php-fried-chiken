<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| TAMBAH MENU
|--------------------------------------------------------------------------
*/
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if($gambar != ""){
        move_uploaded_file($tmp, "uploads/".$gambar);
    }

    mysqli_query($conn,"
        INSERT INTO menu (nama, kategori, harga, gambar, deskripsi, stok)
        VALUES ('$nama','$kategori','$harga','$gambar','$deskripsi','$stok')
    ") or die(mysqli_error($conn));

    header("Location: menu.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA MENU
|--------------------------------------------------------------------------
*/
$menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Menu</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body { background:#0f172a; }

.card {
    background: rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}

.modal-bg{
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(6px);
}

.modal{
    animation: pop .25s ease;
}

@keyframes pop{
    from{ transform: scale(.8); opacity:0 }
    to{ transform: scale(1); opacity:1 }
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
<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold">Data Menu</h1>
        <p class="text-gray-400">Kelola menu makanan & minuman</p>
    </div>

    <button onclick="toggleForm()"
        class="bg-yellow-500 text-black px-5 py-3 rounded-xl font-bold">
        + Tambah Menu
    </button>

</div>

<!-- ================= TAMBAH MODAL ================= -->
<div id="formTambah"
     class="hidden fixed inset-0 modal-bg flex items-center justify-center z-50">

    <div class="modal w-full max-w-2xl bg-slate-900 rounded-3xl p-8">

        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Tambah Menu</h2>
            <button onclick="toggleForm()" class="text-gray-400 text-xl">✕</button>
        </div>

        <form method="POST" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input type="text" name="nama" placeholder="Nama Menu"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <!-- FIX KATEGORI -->
            <select name="kategori"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700 text-white">

                <option value="">-- Pilih Kategori --</option>
                <option value="Makanan">🍗 Makanan</option>
                <option value="Minuman">🥤 Minuman</option>

            </select>

            <input type="number" name="harga" placeholder="Harga"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <input type="number" name="stok" placeholder="Stok"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <textarea name="deskripsi" rows="3"
                class="md:col-span-2 p-3 rounded-xl bg-slate-800 border border-gray-700"
                placeholder="Deskripsi"></textarea>

            <input type="file" name="gambar"
                class="md:col-span-2 p-3 rounded-xl bg-slate-800 border border-gray-700">

            <div class="md:col-span-2 flex gap-3 mt-4">

                <button type="submit" name="tambah"
                    class="flex-1 bg-yellow-500 text-black font-bold py-3 rounded-xl">
                    Simpan
                </button>

                <button type="button" onclick="toggleForm()"
                    class="px-6 py-3 border border-gray-600 rounded-xl">
                    Batal
                </button>

            </div>

        </form>

    </div>
</div>

<!-- TABLE -->
<div class="card rounded-3xl p-6 overflow-x-auto">

<table class="w-full text-left">

<thead>
<tr class="border-b border-gray-700 text-gray-400">
    <th>ID</th>
    <th>Gambar</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($menu)) : ?>

<?php
$img = !empty($row['gambar']) ? "uploads/".$row['gambar'] : "https://via.placeholder.com/80";
?>

<tr class="border-b border-gray-800 hover:bg-white/5">

    <td class="py-4">#<?= $row['id'] ?></td>

    <td class="py-4">
        <img src="<?= $img ?>"
             class="w-14 h-14 rounded-xl object-cover">
    </td>

    <td class="py-4 font-semibold"><?= $row['nama'] ?></td>

    <td class="py-4"><?= $row['kategori'] ?></td>

    <td class="py-4 text-yellow-400 font-bold">
        Rp <?= number_format($row['harga'],0,',','.') ?>
    </td>

    <td class="py-4"><?= $row['stok'] ?></td>

    <td class="py-4 flex gap-3">

        <!-- EDIT -->
        <button onclick='openEdit(
            "<?= $row['id'] ?>",
            "<?= $row['nama'] ?>",
            "<?= $row['kategori'] ?>",
            "<?= $row['harga'] ?>",
            "<?= $row['stok'] ?>",
            <?= json_encode($row['deskripsi']) ?>
        )'
        class="bg-blue-500/20 text-blue-400 px-3 py-2 rounded-xl">
            Edit
        </button>

        <a href="hapus_menu.php?id=<?= $row['id'] ?>"
            onclick="return confirm('Hapus menu ini?')"
            class="bg-red-500/20 text-red-400 px-3 py-2 rounded-xl">
            Hapus
        </a>

    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</main>
</div>

<!-- EDIT MODAL -->
<div id="editModal"
     class="hidden fixed inset-0 modal-bg flex items-center justify-center z-50">

    <div class="modal w-full max-w-2xl bg-slate-900 rounded-3xl p-8">

        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Edit Menu</h2>
            <button onclick="closeEdit()" class="text-gray-400 text-xl">✕</button>
        </div>

        <form method="POST" action="edit_menu.php"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input type="hidden" name="id" id="edit_id">

            <input type="text" name="nama" id="edit_nama"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <select name="kategori" id="edit_kategori"
    class="p-3 rounded-xl bg-slate-800 border border-gray-700 text-white">

    <option value="">-- Pilih Kategori --</option>
    <option value="Makanan">🍗 Makanan</option>
    <option value="Minuman">🥤 Minuman</option>

</select>

            <input type="number" name="harga" id="edit_harga"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <input type="number" name="stok" id="edit_stok"
                class="p-3 rounded-xl bg-slate-800 border border-gray-700">

            <textarea name="deskripsi" id="edit_deskripsi"
                class="md:col-span-2 p-3 rounded-xl bg-slate-800 border border-gray-700"></textarea>

            <div class="md:col-span-2 flex gap-3">

                <button class="flex-1 bg-yellow-500 text-black font-bold py-3 rounded-xl">
                    Update
                </button>

                <button type="button" onclick="closeEdit()"
                    class="px-6 py-3 border border-gray-600 rounded-xl">
                    Batal
                </button>

            </div>

        </form>

    </div>
</div>

<script>

function toggleForm(){
    document.getElementById('formTambah').classList.toggle('hidden');
}

function openEdit(id,nama,kategori,harga,stok,deskripsi){

    document.getElementById('editModal').classList.remove('hidden');

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_stok').value = stok;
    document.getElementById('edit_deskripsi').value = deskripsi;
}

function closeEdit(){
    document.getElementById('editModal').classList.add('hidden');
}

</script>

</body>
</html>