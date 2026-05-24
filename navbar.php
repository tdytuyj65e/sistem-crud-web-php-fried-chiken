<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!-- NAVBAR -->
<header class="fixed top-0 w-full z-50 bg-black/40 backdrop-blur-xl border-b border-yellow-500/20">
  <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">

    <!-- LOGO -->
    <a href="index.php" class="flex items-center gap-3">

      <img src="logo.png"
           alt="Golden Chicken Logo"
           class="w-12 h-12 object-cover rounded-full border border-yellow-500/30">

      <h1 class="text-2xl font-bold text-yellow-400">
        GoldenChicken
      </h1>

    </a>

    <!-- NAVIGATION -->
    <nav class="hidden md:flex gap-8 text-gray-300 items-center">

      <a href="index.php" class="hover:text-yellow-400 transition">
        Home
      </a>

      <a href="menu.php" class="hover:text-yellow-400 transition">
        Menu & Promo
      </a>

      <a href="checkout.php" class="hover:text-yellow-400 transition">
        Keranjang
      </a>

    </nav>

    <!-- RIGHT SIDE -->
    <div class="flex items-center gap-3">

      <!-- SEARCH -->
      <div class="hidden md:flex items-center bg-black/40 border border-yellow-500/20 rounded-xl px-3 py-2">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-yellow-400"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

          <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>

        <input type="text"
               placeholder="Search..."
               class="bg-transparent outline-none text-sm px-2 text-white placeholder-gray-500 w-36">
      </div>

      <?php if(isset($_SESSION['nama'])){ ?>

        <!-- USER LOGIN -->
        <span class="text-yellow-400 font-semibold">
          Halo, <?= $_SESSION['nama']; ?>
        </span>

        <a href="logout.php"
           class="bg-red-500 text-white px-4 py-2 rounded-xl font-semibold hover:bg-red-600 transition">
          Logout
        </a>

      <?php } else { ?>

        <!-- BELUM LOGIN -->
        <a href="login.php"
           class="border border-yellow-500 text-yellow-400 px-4 py-2 rounded-xl font-semibold hover:bg-yellow-500 hover:text-black transition">
          Login
        </a>

        <a href="register.php"
           class="bg-yellow-500 text-black px-4 py-2 rounded-xl font-semibold hover:bg-yellow-400 transition">
          Register
        </a>

      <?php } ?>

    </div>

  </div>
</header>