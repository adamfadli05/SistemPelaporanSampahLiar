<?php
session_start();
require 'koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
    <script>
        tailwind.config = { darkMode: "class", theme: { extend: { colors: { primary: "#00652c", "surface-container": "#e6eeff", "on-surface": "#0d1c2f", "outline-variant": "#becabc" } } } }
    </script>
</head>
<body class="bg-[#f8f9ff] text-[#0d1c2f] flex flex-col min-h-screen">
    
    <header class="bg-white border-b border-gray-200 fixed top-0 left-0 w-full z-50">
        <div class="flex justify-between items-center w-full px-6 md:px-12 h-16 max-w-7xl mx-auto">
            <div class="text-xl font-bold text-[#00652c]">Sistem Pelaporan Sampah Liar</div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="<?= ($page == 'index.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-[#00652c]' ?>" href="index.php">Beranda</a>
                <a class="<?= ($page == 'lapor.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-[#00652c]' ?>" href="<?= $is_logged_in ? 'lapor.php' : 'login.php' ?>">Lapor</a>
                <a class="<?= ($page == 'riwayat.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-[#00652c]' ?>" href="<?= $is_logged_in ? 'riwayat.php' : 'login.php' ?>">Riwayat</a>
            </nav>
            <div class="flex items-center gap-4">
                <?php if ($is_logged_in): ?>
                    <a href="logout.php" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold text-sm hover:opacity-80 transition-all">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="bg-[#00652c] text-white px-6 py-2 rounded-full font-semibold text-sm hover:opacity-80 transition-all">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="pt-16 flex-grow">
        <section class="relative min-h-[700px] flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img alt="Clean Environment" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=2070&auto=format&fit=crop"/>
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent"></div>
            </div>
            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 md:px-12 py-16">
                <div class="max-w-2xl">
                    <h1 class="text-5xl font-bold text-gray-900 mb-6 leading-tight">Wujudkan Lingkungan <span class="text-[#00652c]">Bersih & Sehat</span> Bersama Kami</h1>
                    <p class="text-lg text-gray-700 mb-8">Laporkan tumpukan sampah liar di sekitar Anda. Sinergi antara masyarakat dan pemerintah untuk kota yang lebih nyaman ditinggali.</p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="<?= $is_logged_in ? 'lapor.php' : 'login.php' ?>" class="bg-[#00652c] text-white px-8 py-4 rounded-xl font-bold hover:opacity-90 transition-all shadow-lg flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">add_a_photo</span> Lapor Sampah Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-50/50 pb-32 md:pb-16">
            <div class="max-w-7xl mx-auto px-4 md:px-12">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Cara Kerja Pelaporan</h2>
                    <p class="text-gray-600">Hanya butuh 3 langkah mudah untuk membantu lingkungan Anda.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-green-100 text-green-800 rounded-2xl flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-4xl">photo_camera</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Snap</h3>
                        <p class="text-gray-600">Ambil foto tumpukan sampah liar yang Anda temukan dengan jelas.</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-blue-100 text-blue-800 rounded-2xl flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-4xl">location_on</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Tag</h3>
                        <p class="text-gray-600">Tentukan lokasi koordinat sampah secara otomatis menggunakan GPS.</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="w-16 h-16 bg-[#00652c] text-white rounded-2xl flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-4xl">task_alt</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Resolve</h3>
                        <p class="text-gray-600">Petugas kebersihan akan segera menuju lokasi untuk melakukan pembersihan.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#e6eeff] py-8 mt-auto hidden md:block border-t border-[#becabc]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#00652c] mb-1">Sistem Pelaporan Sampah Liar</h2>
                <p class="text-xs text-gray-600">© 2024 Dinas Lingkungan Hidup</p>
            </div>
        </div>
    </footer>

    <nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 py-3 md:hidden bg-white shadow-[0_-4px_12px_rgba(0,0,0,0.05)] border-t border-gray-200">
        <a class="flex flex-col items-center justify-center <?= ($page == 'index.php') ? 'text-[#00652c]' : 'text-gray-500' ?>" href="index.php">
            <span class="material-symbols-outlined">home</span>
            <span class="text-xs">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center <?= ($page == 'lapor.php') ? 'text-[#00652c]' : 'text-gray-500' ?>" href="<?= $is_logged_in ? 'lapor.php' : 'login.php' ?>">
            <span class="material-symbols-outlined">add_a_photo</span>
            <span class="text-xs">Lapor</span>
        </a>
        <a class="flex flex-col items-center justify-center <?= ($page == 'riwayat.php') ? 'text-[#00652c]' : 'text-gray-500' ?>" href="<?= $is_logged_in ? 'riwayat.php' : 'login.php' ?>">
            <span class="material-symbols-outlined">history</span>
            <span class="text-xs">Riwayat</span>
        </a>
    </nav>
</body>
</html>