<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Peta Sebaran - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        #map { height: 500px; width: 100%; border-radius: 12px; z-index: 1; }
    </style>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: "#00652c", background: "#f8f9ff" } } } }
    </script>
</head>
<body class="bg-background text-gray-900 min-h-screen flex">
    <aside class="hidden md:flex flex-col h-screen w-64 bg-white border-r border-gray-200 fixed left-0 top-0 z-40 p-4 gap-4">
        <div class="mb-8 px-2">
            <h1 class="text-2xl font-bold text-primary">Admin Panel</h1>
            <p class="text-sm text-gray-500">Petugas Kebersihan</p>
        </div>
        <nav class="flex flex-col gap-1">
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" href="index.php">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" href="laporan_masuk.php">
                <span class="material-symbols-outlined">list_alt</span>
                <span>Laporan Masuk</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-green-100 text-green-900 rounded-lg font-bold" href="peta_sebaran.php">
                <span class="material-symbols-outlined">map</span>
                <span>Peta Sebaran</span>
            </a>
        </nav>
        <div class="mt-auto">
            <a href="../logout.php" class="w-full bg-red-600 text-white font-semibold py-3 rounded-xl shadow-sm hover:opacity-90 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">logout</span> Keluar
            </a>
        </div>
    </aside>

    <main class="flex-1 md:ml-64 min-h-screen flex flex-col">
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
            <div class="flex justify-between items-center w-full px-8 h-16 mx-auto">
                <div class="hidden md:flex gap-6">
                    <a class="text-gray-600 font-semibold hover:text-primary" href="index.php">Beranda</a>
                    <a class="text-gray-600 font-semibold hover:text-primary" href="../index.php">Halaman Warga</a>
                </div>
            </div>
        </header>

        <div class="p-8 space-y-8 max-w-7xl w-full">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Peta Sebaran Sampah Liar</h2>
                <p class="text-gray-500">Visualisasi lokasi penumpukan sampah berdasarkan laporan warga secara real-time.</p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200">
                <div id="map"></div>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Set awal titik koordinat tengah peta (Contoh: Jakarta/Indonesia secara umum)
        var map = L.map('map').setView([-6.2088, 106.8456], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        <?php
        // Ambil data koordinat dari database
        $q_map = mysqli_query($koneksi, "SELECT laporan.*, users.nama_lengkap FROM laporan JOIN users ON laporan.user_id = users.id");
        while($data_map = mysqli_fetch_assoc($q_map)) {
            // Pastikan kolom koordinat ada di database Anda (misal kolom 'latitude' dan 'longitude')
            if(!empty($data_map['latitude']) && !empty($data_map['longitude'])) {
        ?>
                L.marker([<?= $data_map['latitude'] ?>, <?= $data_map['longitude'] ?>])
                 .addTo(map)
                 .bindPopup("<b>Pelapor:</b> <?= $data_map['nama_lengkap'] ?><br><b>Deskripsi:</b> <?= substr($data_map['deskripsi'], 0, 50) ?>...<br><b>Status:</b> <?= $data_map['status'] ?>");
        <?php 
            }
        } 
        ?>
    </script>
</body>
</html>