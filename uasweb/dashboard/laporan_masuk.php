<?php
session_start();
require '../koneksi.php';

// Proteksi Halaman Admin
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
    <title>Laporan Masuk - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
            <a class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors" href="index.php">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-green-100 text-green-900 rounded-lg font-bold" href="laporan_masuk.php">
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
                    <a class="text-gray-600 font-semibold hover:text-primary" href="index.php">Beranda</a>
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
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Semua Laporan Masuk</h2>
                <p class="text-gray-500">Kelola dan ubah status laporan penumpukan sampah liar di sini.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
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
                            $query = mysqli_query($koneksi, "SELECT laporan.*, users.nama_lengkap FROM laporan JOIN users ON laporan.user_id = users.id ORDER BY laporan.id DESC");
                            if(mysqli_num_rows($query) == 0) {
                                echo "<tr><td colspan='5' class='px-6 py-8 text-center text-gray-500'>Belum ada laporan masuk.</td></tr>";
                            }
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
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $row['deskripsi'] ?></td>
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
</body>
</html>