<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // cek email sudah ada atau belum
    $cek = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($cek) > 0){

        $error = "Email sudah terdaftar!";

    }else{

        mysqli_query($conn,"
            INSERT INTO users (nama,email,password)
            VALUES ('$nama','$email','$password')
        ");

        $success = "Registrasi berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Golden Chicken</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body{
      background:
      radial-gradient(circle at top, rgba(255,180,0,.15), transparent 30%),
      linear-gradient(to bottom, #120b00, #000);
    }

    .glass{
      background: rgba(0,0,0,0.45);
      backdrop-filter: blur(16px);
    }

    .input-style{
      background: rgba(255,255,255,0.03);
      border: 1px solid rgba(255,200,0,0.12);
      transition: .3s ease;
    }

    .input-style:focus{
      outline: none;
      border-color: #facc15;
      box-shadow: 0 0 0 4px rgba(250,204,21,.08);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center text-white px-6">

<div class="w-full max-w-5xl grid md:grid-cols-2 rounded-3xl overflow-hidden shadow-2xl border border-yellow-500/10">

  <!-- LEFT -->
  <div class="hidden md:flex relative items-center justify-center bg-black/40 p-12">

    <div class="absolute inset-0 bg-yellow-500/10 blur-3xl"></div>

    <div class="relative z-10">

      <div class="inline-flex items-center gap-2 bg-yellow-500/10 border border-yellow-500/20 px-4 py-2 rounded-full text-yellow-300 text-sm">
        Premium Fried Chicken
      </div>

      <h1 class="text-5xl font-bold leading-tight mt-6">
        Join
        <span class="text-yellow-400">Golden Chicken</span>
      </h1>

      <p class="text-gray-400 mt-6 leading-relaxed">
        Daftar akun untuk mulai memesan fried chicken premium favoritmu.
      </p>

    </div>
  </div>

  <!-- RIGHT -->
  <div class="glass p-8 md:p-12">

    <div class="text-center mb-8">
      <h2 class="text-3xl font-bold">
        Register Account
      </h2>

      <p class="text-gray-400 mt-2">
        Buat akun baru
      </p>
    </div>

    <!-- ERROR -->
    <?php if(isset($error)){ ?>
      <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-xl mb-4">
        <?= $error; ?>
      </div>
    <?php } ?>

    <!-- SUCCESS -->
    <?php if(isset($success)){ ?>
      <div class="bg-green-500/20 border border-green-500 text-green-300 p-3 rounded-xl mb-4">
        <?= $success; ?>
      </div>
    <?php } ?>

    <!-- FORM -->
    <form method="POST" class="space-y-5">

      <!-- NAMA -->
      <div>
        <label class="text-sm text-gray-400 block mb-2">
          Nama Lengkap
        </label>

        <input type="text"
               name="nama"
               placeholder="Masukkan nama"
               required
               class="w-full input-style rounded-xl px-4 py-3 text-white">
      </div>

      <!-- EMAIL -->
      <div>
        <label class="text-sm text-gray-400 block mb-2">
          Email
        </label>

        <input type="email"
               name="email"
               placeholder="Masukkan email"
               required
               class="w-full input-style rounded-xl px-4 py-3 text-white">
      </div>

      <!-- PASSWORD -->
      <div>
        <label class="text-sm text-gray-400 block mb-2">
          Password
        </label>

        <input type="password"
               name="password"
               placeholder="Masukkan password"
               required
               class="w-full input-style rounded-xl px-4 py-3 text-white">
      </div>

      <!-- BUTTON -->
      <button
        type="submit"
        name="register"
        class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-black font-bold py-3 rounded-xl hover:scale-[1.02] transition duration-300 shadow-lg shadow-yellow-500/20">

        Daftar Sekarang

      </button>

    </form>

    <!-- LOGIN -->
    <p class="text-center text-gray-500 mt-8">
      Sudah punya akun?

      <a href="login.php"
         class="text-yellow-400 hover:text-yellow-300 font-medium">
        Login Sekarang
      </a>
    </p>

  </div>
</div>

</body>
</html>