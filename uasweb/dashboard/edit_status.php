<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Tangkap ID laporan
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id_laporan = $_GET['id'];

// Ambil data laporan detail
$query = mysqli_query($koneksi, "SELECT laporan.*, users.nama_lengkap FROM laporan JOIN users ON laporan.user_id = users.id WHERE laporan.id='$id_laporan'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: index.php");
    exit;
}

// Proses Update Status
$success = false;
if (isset($_POST['update'])) {
    $status_baru = $_POST['status'];
    $update = mysqli_query($koneksi, "UPDATE laporan SET status='$status_baru' WHERE id='$id_laporan'");
    if ($update) {
        header("Location: index.php"); // Setelah sukses, otomatis lempar balik ke dashboard utama
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Status Laporan - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8f9ff] min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Ubah Status Laporan</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui status tindak lanjut kebersihan dari warga</p>
        </div>

        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-6 space-y-2 text-sm">
            <div>
                <span class="text-gray-500 font-medium">Pelapor:</span>
                <span class="text-gray-900 font-semibold ml-1"><?= $data['nama_lengkap'] ?></span>
            </div>
            <div>
                <span class="text-gray-500 font-medium">Waktu Kirim:</span>
                <span class="text-gray-900 font-semibold ml-1"><?= date('d/m/Y H:i', strtotime($data['tanggal_lapor'])) ?></span>
            </div>
            <div>
                <span class="text-gray-500 font-medium">Isi Deskripsi:</span>
                <p class="text-gray-700 mt-1 italic">"<?= $data['deskripsi'] ?>"</p>
            </div>
        </div>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Status Baru</label>
                <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c] focus:ring-1 focus:ring-[#00652c] font-medium text-gray-800 bg-white">
                    <option value="Menunggu" <?= ($data['status'] == 'Menunggu') ? 'selected' : '' ?>>🔴 Menunggu</option>
                    <option value="Diproses" <?= ($data['status'] == 'Diproses') ? 'selected' : '' ?>>🟡 Diproses</option>
                    <option value="Selesai" <?= ($data['status'] == 'Selesai') ? 'selected' : '' ?>>🟢 Selesai</option>
                </select>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="index.php" class="w-1/2 text-center border border-gray-300 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" name="update" class="w-1/2 bg-[#00652c] text-white font-bold py-3 rounded-lg hover:bg-green-800 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</body>
</html>