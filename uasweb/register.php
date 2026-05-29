<?php
session_start();
require 'koneksi.php';

$error = "";
if (isset($_POST['register'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']); // Disimpan sebagai username
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password) VALUES ('$nama_lengkap', '$email', '$password')");
        if ($insert) {
            echo "<script>alert('Pendaftaran berhasil! Silakan masuk.'); window.location='login.php';</script>";
        } else {
            $error = "Pendaftaran gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-white min-h-screen flex">
    
    <div class="hidden md:flex w-1/2 bg-[#00652c] flex-col justify-between p-12 text-white relative">
        <div class="z-10">
            <div class="flex items-center gap-2 mb-12">
                <span class="material-symbols-outlined text-3xl">recycling</span>
                <span class="font-bold text-xl">Sistem Pelaporan Sampah Liar</span>
            </div>
            <h1 class="text-4xl font-bold mb-4 leading-tight">Wujudkan Lingkungan Bersih Bersama.</h1>
            <p class="text-white/80 leading-relaxed text-sm max-w-md">
                Setiap laporan Anda adalah langkah nyata menuju kota yang lebih asri dan sehat. Bergabunglah dengan ribuan warga lainnya dalam gerakan menjaga kebersihan lingkungan kita.
            </p>
        </div>
        
        <div class="mt-8 z-10 bg-white/10 p-4 rounded-2xl backdrop-blur flex items-center gap-4">
            <div class="flex -space-x-3">
                <div class="w-8 h-8 rounded-full bg-green-200 border-2 border-[#00652c]"></div>
                <div class="w-8 h-8 rounded-full bg-blue-200 border-2 border-[#00652c]"></div>
                <div class="w-8 h-8 rounded-full bg-yellow-200 border-2 border-[#00652c]"></div>
            </div>
            <p class="text-xs font-semibold">+1,200 Warga telah bergabung bulan ini</p>
        </div>
    </div>

    <div class="w-full md:w-1/2 flex flex-col justify-center px-8 md:px-20 py-8 overflow-y-auto">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Warga</h2>
        <p class="text-gray-500 text-sm mb-8">Lengkapi data diri Anda untuk mulai berkontribusi.</p>

        <?php if($error): ?>
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4" id="regForm">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">person</span>
                    <input type="text" name="nama_lengkap" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c]" placeholder="Masukkan nama sesuai KTP" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon/WhatsApp <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">call</span>
                    <input type="tel" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c]" placeholder="Contoh: 081234567890" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">mail</span>
                    <input type="email" name="email" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c]" placeholder="nama@email.com" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">lock</span>
                        <input type="password" id="pass" name="password" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c]" placeholder="••••••••" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">lock_reset</span>
                        <input type="password" id="confirm" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c]" placeholder="••••••••" required>
                    </div>
                </div>
            </div>

            <div class="flex items-start gap-2 pt-2">
                <input type="checkbox" required class="mt-1 rounded text-[#00652c] focus:ring-[#00652c]">
                <span class="text-xs text-gray-600">Saya menyetujui <a href="#" class="font-bold text-[#00652c]">Syarat dan Ketentuan</a> serta <a href="#" class="font-bold text-[#00652c]">Kebijakan Privasi</a> yang berlaku.</span>
            </div>

            <button type="submit" name="register" class="w-full bg-[#00652c] text-white font-bold py-3 rounded-lg flex justify-center items-center gap-2 hover:bg-green-800 transition-colors mt-2">
                Daftar Sekarang <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-6">
            Sudah punya akun? <a href="login.php" class="font-bold text-[#00652c] hover:underline">Masuk di sini</a>
        </p>
    </div>

    <script>
        document.getElementById('regForm').onsubmit = function(e) {
            if(document.getElementById('pass').value !== document.getElementById('confirm').value) {
                e.preventDefault();
                alert('Kata sandi dan konfirmasi tidak cocok!');
            }
        };
    </script>
</body>
</html>