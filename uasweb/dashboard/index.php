<?php
session_start();
require '../koneksi.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil Statistik untuk Card
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan");
$total_laporan = mysqli_fetch_assoc($q_total)['total'];

$q_tunggu = mysqli_query($koneksi, "SELECT COUNT(*) as tunggu FROM laporan WHERE status='Menunggu'");
$menunggu = mysqli_fetch_assoc($q_tunggu)['tunggu'];

$q_proses = mysqli_query($koneksi, "SELECT COUNT(*) as proses FROM laporan WHERE status='Diproses'");
$proses = mysqli_fetch_assoc($q_proses)['proses'];

$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as selesai FROM laporan WHERE status='Selesai'");
$selesai = mysqli_fetch_assoc($q_selesai)['selesai'];

$q_today = mysqli_query($koneksi, "SELECT COUNT(*) as today FROM laporan WHERE DATE(tanggal_lapor) = CURDATE()");
$hari_ini = mysqli_fetch_assoc($q_today)['today'];

// Data untuk Grafik Bulanan (7 Bulan Terakhir)
$bulan_labels = [];
$bulan_counts = [];
for ($i = 6; $i >= 0; $i--) {
    $bulan_labels[] = date('F', strtotime("-$i month"));
    $m = date('m', strtotime("-$i month"));
    $y = date('Y', strtotime("-$i month"));
    
    $q_bln = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM laporan WHERE MONTH(tanggal_lapor)='$m' AND YEAR(tanggal_lapor)='$y'");
    $bulan_counts[] = mysqli_fetch_assoc($q_bln)['jml'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Admin Dashboard - Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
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
            <a class="flex items-center gap-3 px-4 py-3 bg-green-100 text-green-900 rounded-lg font-bold" href="index.php">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" href="laporan_masuk.php">
                <span class="material-symbols-outlined">list_alt</span>
                <span>Laporan Masuk</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" href="peta_sebaran.php">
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
                    <a class="text-primary border-b-2 border-primary pb-1 font-semibold" href="index.php">Beranda</a>
                    <a class="text-gray-600 font-semibold hover:text-primary" href="../index.php">Halaman Warga</a>
                </div>
                <div class="flex items-center gap-4 ml-auto">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-3xl">account_circle</span>
                        <span class="font-semibold text-gray-800">Admin Utama</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8 space-y-8 max-w-7xl w-full">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Ringkasan Statistik</h2>
                    <p class="text-gray-500">Pantau status laporan kebersihan kota secara real-time.</p>
                </div>
                <div class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm">
                    <span class="material-symbols-outlined text-primary text-sm">calendar_today</span>
                    <span class="text-sm font-semibold text-gray-600"><?= date('d M Y') ?></span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start">
                        <span class="p-2 bg-blue-100 rounded-lg"><span class="material-symbols-outlined text-blue-700">folder_shared</span></span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Laporan</h3>
                        <p class="text-3xl font-bold text-gray-900"><?= $total_laporan ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start">
                        <span class="p-2 bg-red-100 rounded-lg"><span class="material-symbols-outlined text-red-700">pending_actions</span></span>
                        <span class="text-red-600 font-bold text-sm">High</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Menunggu</h3>
                        <p class="text-3xl font-bold text-gray-900"><?= $menunggu ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start">
                        <span class="p-2 bg-green-100 rounded-lg"><span class="material-symbols-outlined text-green-700">check_circle</span></span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Selesai</h3>
                        <p class="text-3xl font-bold text-gray-900"><?= $selesai ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start">
                        <span class="p-2 bg-purple-100 rounded-lg"><span class="material-symbols-outlined text-purple-700">today</span></span>
                        <span class="text-purple-600 font-bold text-sm">New</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Laporan Hari Ini</h3>
                        <p class="text-3xl font-bold text-gray-900"><?= $hari_ini ?></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 lg:col-span-2">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Tren Laporan Masuk (Bulanan)</h3>
                    <div class="relative w-full h-64">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Persentase Status</h3>
                    <div class="relative w-full h-64 flex justify-center">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-900">Laporan Terbaru</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider">
                                <th class="px-6 py-4 font-semibold">Pelapor</th>
                                <th class="px-6 py-4 font-semibold">Deskripsi</th>
                                <th class="px-6 py-4 font-semibold">Waktu</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php
                            $query = mysqli_query($koneksi, "SELECT laporan.*, users.nama_lengkap FROM laporan JOIN users ON laporan.user_id = users.id ORDER BY laporan.id DESC LIMIT 10");
                            while ($row = mysqli_fetch_assoc($query)) {
                                $badge = "bg-gray-100 text-gray-700";
                                if ($row['status'] == 'Menunggu') $badge = "bg-red-100 text-red-700";
                                if ($row['status'] == 'Diproses') $badge = "bg-yellow-100 text-yellow-800";
                                if ($row['status'] == 'Selesai') $badge = "bg-green-100 text-green-800";
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold text-xs">
                                            <?= substr($row['nama_lengkap'], 0, 2) ?>
                                        </div>
                                        <span class="font-semibold text-gray-900"><?= $row['nama_lengkap'] ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= substr($row['deskripsi'], 0, 30) ?>...</td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y H:i', strtotime($row['tanggal_lapor'])) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold <?= $badge ?>"><?= $row['status'] ?></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="edit_status.php?id=<?= $row['id'] ?>" class="p-2 text-gray-500 hover:text-primary transition-colors inline-block">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        // 1. Inisialisasi Grafik Batang (Tren Bulanan)
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?= json_encode($bulan_labels) ?>,
                datasets: [{
                    label: 'Jumlah Laporan Masuk',
                    data: <?= json_encode($bulan_counts) ?>,
                    backgroundColor: '#00652c', // Hijau menyesuaikan tema asli Anda
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // 2. Inisialisasi Grafik Lingkaran (Proporsi Status)
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai'],
                datasets: [{
                    data: [<?= $menunggu ?>, <?= $proses ?>, <?= $selesai ?>],
                    backgroundColor: ['#dc2626', '#eab308', '#16a34a'], // Merah, Kuning, Hijau terang
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>