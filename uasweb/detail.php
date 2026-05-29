<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit;
}

$laporan_id = mysqli_real_escape_string($koneksi, $_GET['id']);
$user_id = $_SESSION['user_id'];

// Ambil data laporan spesifik milik user
$query = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id='$laporan_id' AND user_id='$user_id'");
if (mysqli_num_rows($query) === 0) {
    header("Location: riwayat.php");
    exit;
}

$data = mysqli_fetch_assoc($query);
$status = $data['status'];
$page = 'riwayat.php'; // Biar riwayat tetap aktif di navbar
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelacakan Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8f9ff] text-[#0d1c2f] flex flex-col min-h-screen">
    
    <header class="bg-white border-b border-gray-200 fixed top-0 left-0 w-full z-50">
        <div class="flex justify-between items-center w-full px-6 md:px-12 h-16 max-w-7xl mx-auto">
            <div class="text-xl font-bold text-[#00652c]">Sistem Pelaporan Sampah Liar</div>
            <nav class="hidden md:flex items-center gap-6">
                <a class="text-gray-500 font-semibold text-sm hover:text-[#00652c]" href="index.php">Beranda</a>
                <a class="text-gray-500 font-semibold text-sm hover:text-[#00652c]" href="lapor.php">Lapor</a>
                <a class="text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold text-sm" href="riwayat.php">Riwayat</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="logout.php" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold text-sm hover:opacity-80 transition-all">Keluar</a>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-5xl mx-auto w-full px-6 pt-28 pb-32 md:pb-16">
        <div class="mb-6 flex items-center gap-2">
            <a href="riwayat.php" class="flex items-center text-gray-500 hover:text-[#00652c] font-semibold text-sm">
                <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali ke Riwayat
            </a>
        </div>

        <h1 class="text-2xl font-bold mb-8">Status Pelacakan Laporan</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1 bg-white border border-gray-200 rounded-xl p-5 shadow-sm h-fit">
                <div class="rounded-xl overflow-hidden h-48 mb-4 border">
                    <img src="aset/uploads/<?= $data['foto'] ?>" class="w-full h-full object-cover shadow-inner" alt="Foto Laporan">
                </div>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase">Waktu Pengiriman</p>
                        <p class="text-sm font-medium"><?= date('d M Y - H:i', strtotime($data['tanggal_lapor'] ?? date('Y-m-d H:i'))) ?> WIB</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase">Deskripsi Kejadian</p>
                        <p class="text-sm text-gray-700 leading-relaxed"><?= $data['deskripsi'] ?></p>
                    </div>
                    <div class="pt-2 border-t border-gray-100">
                        <a href="https://maps.google.com/?q=<?= $data['latitude'] ?>,<?= $data['longitude'] ?>" target="_blank" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">map</span> Lihat Titik Koordinat GPS
                        </a>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 bg-white border border-gray-200 rounded-xl p-6 md:p-8 shadow-sm">
                <h2 class="font-bold text-lg mb-6">Progres Pembersihan Lapangan</h2>

                <div class="relative pl-8 space-y-8 before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-gray-200">
                    
                    <div class="absolute left-[11px] top-2 w-0.5 bg-[#00652c] transition-all" 
                         style="height: <?= ($status == 'Menunggu') ? '0%' : (($status == 'Diproses') ? '50%' : '100%') ?>;">
                    </div>

                    <div class="relative flex items-start gap-4">
                        <div class="absolute -left-[31px] w-6 h-6 rounded-full flex items-center justify-center z-10 text-white font-bold text-xs bg-[#00652c]">
                            <span class="material-symbols-outlined text-xs">check</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#00652c]">Laporan Berhasil Dikirim</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Sistem telah memverifikasi laporan foto dan data koordinat GPS Anda.</p>
                        </div>
                    </div>

                    <div class="relative flex items-start gap-4">
                        <?php if ($status == 'Diproses' || $status == 'Selesai'): ?>
                            <div class="absolute -left-[31px] w-6 h-6 rounded-full flex items-center justify-center z-10 text-white font-bold text-xs bg-[#0076a9]">
                                <span class="material-symbols-outlined text-xs"><?= ($status == 'Selesai') ? 'check' : 'autorenew' ?></span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-[#0076a9]">Petugas Menuju Lokasi</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Dinas Lingkungan Hidup mengonfirmasi laporan dan armada pembersih sedang meluncur ke TKP.</p>
                            </div>
                        <?php else: ?>
                            <div class="absolute -left-[31px] w-6 h-6 rounded-full flex items-center justify-center z-10 text-gray-400 border-2 border-gray-200 bg-white font-bold text-xs">2</div>
                            <div>
                                <h3 class="font-bold text-sm text-gray-400">Menunggu Validasi Petugas</h3>
                                <p class="text-xs text-gray-300 mt-0.5">Laporan masuk antrean penugasan wilayah operasional armada kebersihan.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="relative flex items-start gap-4">
                        <?php if ($status == 'Selesai'): ?>
                            <div class="absolute -left-[31px] w-6 h-6 rounded-full flex items-center justify-center z-10 text-white font-bold text-xs bg-[#15803d]">
                                <span class="material-symbols-outlined text-xs">task_alt</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-[#15803d]">Pembersihan Selesai</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Lokasi tumpukan sampah liar telah bersih total. Terima kasih atas kontribusi aktif Anda!</p>
                            </div>
                        <?php else: ?>
                            <div class="absolute -left-[31px] w-6 h-6 rounded-full flex items-center justify-center z-10 text-gray-400 border-2 border-gray-200 bg-white font-bold text-xs">3</div>
                            <div>
                                <h3 class="font-bold text-sm text-gray-400">Selesai Dibersihkan</h3>
                                <p class="text-xs text-gray-300 mt-0.5">Bukti foto lokasi bersih akan diunggah setelah penanganan selesai.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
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
        <a class="flex flex-col items-center justify-center text-gray-500" href="index.php">
            <span class="material-symbols-outlined">home</span><span class="text-xs">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center text-gray-500" href="lapor.php">
            <span class="material-symbols-outlined">add_a_photo</span><span class="text-xs">Lapor</span>
        </a>
        <a class="flex flex-col items-center justify-center text-[#00652c]" href="riwayat.php">
            <span class="material-symbols-outlined">history</span><span class="text-xs">Riwayat</span>
        </a>
    </nav>
</body>
</html>