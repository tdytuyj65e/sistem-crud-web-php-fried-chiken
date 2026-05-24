<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- NAVBAR ADMIN / SIDEBAR -->
<aside class="w-72 min-h-screen bg-white/5 backdrop-blur-xl border-r border-white/10 p-6 shadow-2xl">

    <!-- LOGO -->
    <div class="flex items-center gap-4 mb-10">

        <div class="w-12 h-12 rounded-full bg-yellow-400 flex items-center justify-center text-black font-bold text-xl shadow-lg">
            G
        </div>

        <div>
            <h1 class="text-2xl font-bold text-yellow-400">
                GoldenChicken
            </h1>
            <p class="text-sm text-gray-400">
                Admin Panel
            </p>
        </div>

    </div>

    <!-- MENU -->
    <nav class="space-y-3">

        <!-- DASHBOARD -->
        <a href="dashboard.php"
           class="flex items-center gap-3 p-4 rounded-2xl transition duration-300
           <?= ($current_page == 'dashboard.php') 
                ? 'bg-yellow-400/10 text-yellow-400' 
                : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="text-lg">📊</span>
            <span>Dashboard</span>
        </a>

        <!-- DATA MENU -->
        <a href="datamenu.php"
           class="flex items-center gap-3 p-4 rounded-2xl transition duration-300
           <?= ($current_page == 'menu.php') 
                ? 'bg-yellow-400/10 text-yellow-400' 
                : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="text-lg">🍗</span>
            <span>Data Menu</span>
        </a>

        <!-- PESANAN -->
        <a href="pesanan.php"
           class="flex items-center gap-3 p-4 rounded-2xl transition duration-300
           <?= ($current_page == 'pesanan.php') 
                ? 'bg-yellow-400/10 text-yellow-400' 
                : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="text-lg">🛒</span>
            <span>Pesanan</span>
        </a>

        <!-- CUSTOMER -->
        <a href="customer.php"
           class="flex items-center gap-3 p-4 rounded-2xl transition duration-300
           <?= ($current_page == 'customer.php') 
                ? 'bg-yellow-400/10 text-yellow-400' 
                : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="text-lg">👤</span>
            <span>Customer</span>
        </a>

 

        <!-- LOGOUT -->
        <div class="pt-8 border-t border-white/10 mt-8">

            <a href="logout.php"
               class="flex items-center gap-3 p-4 rounded-2xl text-red-400 hover:bg-red-500/10 transition duration-300">
                <span class="text-lg">🚪</span>
                <span>Logout</span>
            </a>

        </div>

    </nav>

</aside>