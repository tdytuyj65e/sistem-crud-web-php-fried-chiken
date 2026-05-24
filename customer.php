<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| UPDATE ROLE
|--------------------------------------------------------------------------
*/
if (isset($_POST['update_role'])) {
    $id   = $_POST['id'];
    $role = $_POST['role'];

    mysqli_query($conn, "
        UPDATE users 
        SET role='$role' 
        WHERE id='$id'
    ");

    header("Location: data_customer.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA USER
|--------------------------------------------------------------------------
*/
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Customer</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body { background:#0f172a; }

.card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
}

/* modal */
.modal-bg {
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(6px);
}

.modal {
    animation: pop .25s ease;
}

@keyframes pop {
    from { transform: scale(.8); opacity:0 }
    to { transform: scale(1); opacity:1 }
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
    <h1 class="text-3xl font-bold">Data Customer</h1>
    <p class="text-gray-400">Kelola user & role (admin / user)</p>
</div>

<!-- TABLE -->
<div class="card rounded-3xl p-6 overflow-x-auto">

<table class="w-full text-left">

<thead>
<tr class="border-b border-gray-700 text-gray-400">
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($users)) : ?>

<tr class="border-b border-gray-800 hover:bg-white/5">

    <td class="py-4">#<?= $row['id'] ?></td>

    <td class="py-4 font-semibold"><?= $row['nama'] ?></td>

    <td class="py-4 text-gray-300"><?= $row['email'] ?></td>

    <td class="py-4">
        <?php if($row['role'] == 'admin') : ?>
            <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-xl">
                Admin
            </span>
        <?php else : ?>
            <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-xl">
                User
            </span>
        <?php endif; ?>
    </td>

    <td class="py-4">
        <button onclick="openModal(<?= $row['id'] ?>,'<?= $row['role'] ?>')"
            class="bg-yellow-500 text-black px-3 py-2 rounded-xl font-bold">
            Ubah Role
        </button>
    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</main>
</div>

<!-- MODAL -->
<div id="modal"
     class="hidden fixed inset-0 modal-bg flex items-center justify-center z-50">

    <div class="modal w-full max-w-md bg-slate-900 p-6 rounded-3xl">

        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">Ubah Role User</h2>
            <button onclick="closeModal()" class="text-gray-400">✕</button>
        </div>

        <form method="POST">

            <input type="hidden" name="id" id="user_id">

            <label class="text-sm text-gray-400">Role</label>
            <select name="role" id="user_role"
                class="w-full p-3 rounded-xl bg-slate-800 border border-gray-700 mt-2">

                <option value="user">User</option>
                <option value="admin">Admin</option>

            </select>

            <button type="submit" name="update_role"
                class="w-full mt-5 bg-yellow-500 text-black font-bold py-3 rounded-xl">
                Simpan Perubahan
            </button>

        </form>

    </div>
</div>

<script>
function openModal(id, role){
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('user_id').value = id;
    document.getElementById('user_role').value = role;
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
}
</script>

</body>
</html>