<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$is_logged_in = true;
$page = basename($_SERVER['PHP_SELF']);

// Hitung Statistik
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE user_id='$user_id'");
$d_total = mysqli_fetch_assoc($q_total)['total'];

$q_proses = mysqli_query($koneksi, "SELECT COUNT(*) as proses FROM laporan WHERE user_id='$user_id' AND status='Diproses'");
$d_proses = mysqli_fetch_assoc($q_proses)['proses'];

$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as selesai FROM laporan WHERE user_id='$user_id' AND status='Selesai'");
$d_selesai = mysqli_fetch_assoc($q_selesai)['selesai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - Sistem Pelaporan Sampah Liar</title>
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
                <a class="<?= ($page == 'index.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold text-sm' : 'text-gray-500 font-semibold text-sm hover:text-[#00652c]' ?>" href="index.php">Beranda</a>
                <a class="<?= ($page == 'lapor.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold text-sm' : 'text-gray-500 font-semibold text-sm hover:text-[#00652c]' ?>" href="lapor.php">Lapor</a>
                <a class="<?= ($page == 'riwayat.php') ? 'text-[#00652c] border-b-2 border-[#00652c] pb-1 font-semibold text-sm' : 'text-gray-500 font-semibold text-sm hover:text-[#00652c]' ?>" href="riwayat.php">Riwayat</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="logout.php" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold text-sm hover:opacity-80 transition-all">Keluar</a>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl mx-auto w-full px-6 md:px-12 pt-28 pb-32 md:pb-16">
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2">Riwayat Laporan</h1>
            <p class="text-gray-600">Pantau status laporan sampah liar yang telah Anda kirimkan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-[#e6eeff] rounded-xl p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-[#00652c] text-white rounded-full flex items-center justify-center"><span class="material-symbols-outlined">description</span></div>
                <div><p class="text-xs text-gray-600 font-bold uppercase tracking-wider">Total Laporan</p><p class="text-2xl font-bold"><?= $d_total ?></p></div>
            </div>
            <div class="bg-[#e6f4f1] rounded-xl p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-[#0076a9] text-white rounded-full flex items-center justify-center"><span class="material-symbols-outlined">pending_actions</span></div>
                <div><p class="text-xs text-gray-600 font-bold uppercase tracking-wider">Dalam Proses</p><p class="text-2xl font-bold"><?= $d_proses ?></p></div>
            </div>
            <div class="bg-[#eaf8ec] rounded-xl p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-[#15803d] text-white rounded-full flex items-center justify-center"><span class="material-symbols-outlined">check_circle</span></div>
                <div><p class="text-xs text-gray-600 font-bold uppercase tracking-wider">Selesai</p><p class="text-2xl font-bold"><?= $d_selesai ?></p></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $query_laporan = mysqli_query($koneksi, "SELECT * FROM laporan WHERE user_id = '$user_id' ORDER BY id DESC");
            if (mysqli_num_rows($query_laporan) > 0) {
                while ($row = mysqli_fetch_assoc($query_laporan)) {
                    $badge_color = "bg-gray-100 text-gray-800";
                    if($row['status'] == 'Selesai') $badge_color = "bg-[#00652c] text-white";
                    if($row['status'] == 'Diproses') $badge_color = "bg-[#0076a9] text-white";
            ?>
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm flex flex-col">
                <div class="relative h-48">
                    <img src="aset/uploads/<?= $row['foto'] ?>" class="w-full h-full object-cover" alt="Foto Laporan">
                    <div class="absolute top-3 right-3 <?= $badge_color ?> px-3 py-1 rounded-full text-xs font-bold shadow-sm">
                        <?= $row['status'] ?>
                    </div>
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <p class="text-xs text-gray-500 mb-2"><?= date('d F Y', strtotime($row['tanggal_lapor'] ?? date('Y-m-d'))) ?></p>
                    <h3 class="font-bold text-lg mb-4 line-clamp-2"><?= $row['deskripsi'] ?></h3>
                    
                    <a href="detail.php?id=<?= $row['id'] ?>" class="w-full text-center py-2 bg-[#e6eeff] text-[#0076a9] font-bold text-sm rounded-lg hover:bg-blue-100 transition-colors mt-auto block">
                        Lihat Detail Progres
                    </a>
                </div>
            </div>
            <?php } } else { ?>
            <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-gray-200">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inbox</span>
                <p class="text-gray-500">Anda belum memiliki riwayat pelaporan.</p>
            </div>
            <?php } ?>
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