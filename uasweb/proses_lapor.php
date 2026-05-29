<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);
    
    // Tangkap data wilayah baru
    $desa = mysqli_real_escape_string($koneksi, $_POST['desa']);
    $kecamatan = mysqli_real_escape_string($koneksi, $_POST['kecamatan']);
    $kabupaten = mysqli_real_escape_string($koneksi, $_POST['kabupaten']);

    // Folder tujuan sesuai dengan screenshot struktur VS Code Anda (folder 'aset')
    $folder_tujuan = 'aset/uploads/';
    
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0777, true);
    }

    $nama_file = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    
    if ($_FILES['foto']['error'] === 4) {
        echo "<script>alert('Pilih foto terlebih dahulu!'); window.location='lapor.php';</script>";
        exit;
    }

    $extensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $nama_file_baru = uniqid() . '.' . $extensi;
    $tujuan = $folder_tujuan . $nama_file_baru;

    if (move_uploaded_file($tmp_name, $tujuan)) {
        // Query Simpan lengkap dengan kolom wilayah desa, kecamatan, kabupaten
        $query = "INSERT INTO laporan (user_id, deskripsi, foto, latitude, longitude, desa, kecamatan, kabupaten, status) 
                  VALUES ('$user_id', '$deskripsi', '$nama_file_baru', '$latitude', '$longitude', '$desa', '$kecamatan', '$kabupaten', 'Menunggu')";
                  
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Laporan berhasil dikirim!'); window.location='riwayat.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan laporan ke database.'); window.location='lapor.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload foto. Pastikan folder aset/uploads/ tersedia!'); window.location='lapor.php';</script>";
    }
}
?>