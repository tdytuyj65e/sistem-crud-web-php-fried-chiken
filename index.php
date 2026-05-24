<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

/*
|--------------------------------------------------------------------------
| AMBIL DATA MENU
|--------------------------------------------------------------------------
*/
$query = mysqli_query($conn, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Golden Chicken - Premium Fried Chicken</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    html { scroll-behavior: smooth; }

    body {
      background: radial-gradient(circle at top, #3b2a0a, #000);
    }

    #menuSlider {
      will-change: transform;
    }

    .card-hover {
      transition: 0.4s ease;
    }

    .card-hover:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px rgba(255, 200, 0, 0.15);
    }
  </style>
</head>

<body class="text-white">

<!-- HERO -->
<section class="pt-28 py-20">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

    <div>
      <span class="bg-yellow-500/20 text-yellow-300 px-4 py-1 rounded-full text-sm">
        Best Fried Chicken
      </span>

      <h2 class="text-5xl font-bold mt-4 leading-tight">
        Crispy Chicken <span class="text-yellow-400">Premium Taste</span>
      </h2>

      <p class="text-gray-400 mt-4">
        Ayam crispy, juicy, dan fresh setiap hari.
      </p>

      <div class="flex gap-4 mt-6">
        <a href="#menu"
           class="bg-yellow-500 text-black px-6 py-3 rounded-xl font-bold">
          Lihat Menu
        </a>

        <a href="#promo"
           class="border border-yellow-500 px-6 py-3 rounded-xl">
          Promo
        </a>
      </div>
    </div>

    <div>
      <img src="./20250701141944-fried-20chicken.png"
           alt="Fried Chicken">
    </div>

  </div>
</section>

<!-- MENU -->
<section id="menu" class="py-24">
  <div class="max-w-6xl mx-auto px-6">

    <div class="text-center mb-12">
      <h3 class="text-4xl font-bold text-yellow-400">Menu Premium</h3>
      <p class="text-gray-400 mt-3">Geser menu dengan tombol</p>
    </div>

    <div class="relative overflow-hidden">

      <button onclick="moveSlide(-1)"
        class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/60 text-yellow-400 p-3 rounded-full z-10">
        ‹
      </button>

      <button onclick="moveSlide(1)"
        class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/60 text-yellow-400 p-3 rounded-full z-10">
        ›
      </button>

      <div id="menuSlider"
        class="flex transition-transform duration-700 ease-in-out">

        <?php while($row = mysqli_fetch_assoc($query)) { ?>

        <?php
          // FIX GAMBAR AMAN
          $img = !empty($row['gambar']) ? "uploads/".$row['gambar'] : "https://via.placeholder.com/400x300";
        ?>

        <div class="min-w-full md:min-w-[33.33%] p-4">

          <div class="bg-black/40 border border-yellow-500/20 rounded-2xl card-hover overflow-hidden">

            <img src="<?= $img ?>"
                 class="h-44 w-full object-cover">

            <div class="p-5">

              <h4 class="text-yellow-400 text-xl">
                <?= $row['nama']; ?>
              </h4>

              <p class="text-gray-400">
                <?= $row['deskripsi']; ?>
              </p>

              <p class="font-bold">
                Rp <?= number_format($row['harga']); ?>
              </p>

              <a href="tambah_keranjang.php?id=<?= $row['id']; ?>"
                 class="mt-3 inline-block bg-yellow-500 text-black px-4 py-2 rounded-lg hover:bg-yellow-400">
                 Tambah ke Keranjang
              </a>

            </div>

          </div>

        </div>

        <?php } ?>

      </div>
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="bg-black/60 border-t border-yellow-500/20 text-gray-400">

  <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">

    <div>
      <h3 class="text-yellow-400 font-bold text-lg mb-3">📍 Alamat</h3>
      <p>
        Golden Chicken<br>
        Jl. Raya Utama No. 12<br>
        Curup, Bengkulu, Indonesia
      </p>
    </div>

    <div>
      <h3 class="text-yellow-400 font-bold text-lg mb-3">📱 Sosial Media</h3>

      <div class="space-y-2">
        <a href="#" class="block hover:text-yellow-400 transition">
          Instagram: @goldenchicken
        </a>

        <a href="#" class="block hover:text-yellow-400 transition">
          Facebook: Golden Chicken Official
        </a>

        <a href="#" class="block hover:text-yellow-400 transition">
          WhatsApp: 08xx-xxxx-xxxx
        </a>
      </div>
    </div>

    <div class="text-center md:text-right">
      <h3 class="text-yellow-400 font-bold text-lg mb-3">Golden Chicken</h3>
      <p>
        Ayam crispy premium dengan rasa terbaik.<br>
        © 2026 All Rights Reserved
      </p>
    </div>

  </div>

</footer>

<script>
  let currentIndex = 0;

  function moveSlide(direction) {
    const slider = document.getElementById("menuSlider");
    const total = slider.children.length;

    currentIndex += direction;

    if (currentIndex < 0) currentIndex = total - 1;
    if (currentIndex >= total) currentIndex = 0;

    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
  }
</script>

</body>
</html>