<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"
        SELECT * FROM users
        WHERE email='$email'
    ");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        // cek password
        if($password == $user['password']){

            // simpan session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            /*
            |--------------------------------------------------------------------------
            | FILTER ROLE
            |--------------------------------------------------------------------------
            */

            // jika admin
            if($user['role'] == 'admin'){

                header("Location: dashboard.php");
                exit;

            }

            // jika customer
            else{

                header("Location: index.php");
                exit;

            }

        }else{
            $error = "Password salah!";
        }

    }else{
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Golden Chicken</title>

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
          Welcome to
          <span class="text-yellow-400">Golden Chicken</span>
        </h1>

        <p class="text-gray-400 mt-6 leading-relaxed">
          Nikmati pengalaman memesan fried chicken premium dengan tampilan modern,
          cepat, dan mudah digunakan.
        </p>

      </div>
    </div>

    <!-- RIGHT -->
    <div class="glass p-8 md:p-12">

      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold">
          Login Account
        </h2>

        <p class="text-gray-400 mt-2">
          Masuk untuk melanjutkan pesanan Anda
        </p>
      </div>

      <?php if(isset($error)){ ?>
      <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-xl mb-4 text-sm">
        <?= $error; ?>
      </div>
      <?php } ?>

      <!-- FORM -->
      <form method="POST" class="space-y-5">

        <!-- EMAIL -->
        <div>
          <label class="text-sm text-gray-400 block mb-2">
            Email Address
          </label>

          <input type="email"
                 name="email"
                 placeholder="Masukkan email"
                 class="w-full input-style rounded-xl px-4 py-3 text-white"
                 required>
        </div>

        <!-- PASSWORD -->
        <div>
          <label class="text-sm text-gray-400 block mb-2">
            Password
          </label>

          <input type="password"
                 name="password"
                 placeholder="Masukkan password"
                 class="w-full input-style rounded-xl px-4 py-3 text-white"
                 required>
        </div>

        <!-- REMEMBER -->
        <div class="flex items-center justify-between text-sm">

          <label class="flex items-center gap-2 text-gray-400">
            <input type="checkbox" class="accent-yellow-400">
            Remember me
          </label>

          <a href="#" class="text-yellow-400 hover:text-yellow-300">
            Forgot Password?
          </a>

        </div>

        <!-- BUTTON -->
        <button
          type="submit"
          name="login"
          class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-black font-bold py-3 rounded-xl hover:scale-[1.02] transition duration-300 shadow-lg shadow-yellow-500/20">

          Login Sekarang

        </button>

      </form>

      <p class="text-center text-gray-500 mt-8">
        Belum punya akun?
        <a href="register.php" class="text-yellow-400 hover:text-yellow-300 font-medium">
          Daftar Sekarang
        </a>
      </p>

    </div>

  </div>

</body>
</html>