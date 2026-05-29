<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("Location: dashboard/index.php");
    else header("Location: index.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cek Admin
    $q_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
    if (mysqli_num_rows($q_admin) > 0) {
        $data = mysqli_fetch_assoc($q_admin);
        if (password_verify($password, $data['password'])) {
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['role'] = 'admin';
            header("Location: dashboard/index.php");
            exit;
        }
    }

    // Cek User
    $q_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($q_user) > 0) {
        $data = mysqli_fetch_assoc($q_user);
        if (password_verify($password, $data['password'])) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['role'] = 'user';
            header("Location: index.php");
            exit;
        }
    }
    $error = "Email/Nomor Telepon atau Kata Sandi salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-white min-h-screen flex">
    <div class="w-full md:w-1/2 flex flex-col justify-center px-8 md:px-24">
        <h1 class="text-2xl font-bold text-[#00652c] mb-2">Sistem Pelaporan Sampah Liar</h1>
        <p class="text-gray-600 mb-8">Masuk untuk membantu menjaga kebersihan lingkungan kita.</p>

        <?php if($error): ?>
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email atau Nomor Telepon</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">mail</span>
                    <input type="text" name="username" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c] focus:ring-1 focus:ring-[#00652c]" placeholder="nama@email.com" required>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">lock</span>
                    <input type="password" name="password" id="password" class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c] focus:ring-1 focus:ring-[#00652c]" placeholder="••••••••" required>
                    <button type="button" onclick="togglePassword()" class="absolute right-3 top-3 text-gray-400 hover:text-[#00652c]">
                        <span class="material-symbols-outlined" id="eye-icon">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="rounded text-[#00652c] focus:ring-[#00652c]">
                    <span class="text-sm text-gray-600">Ingat Saya</span>
                </label>
                <a href="#" class="text-sm font-bold text-[#00652c] hover:underline">Lupa Kata Sandi?</a>
            </div>

            <button type="submit" name="login" class="w-full bg-[#00652c] text-white font-bold py-3 rounded-lg flex justify-center items-center gap-2 hover:bg-green-800 transition-colors">
                Masuk <span class="material-symbols-outlined text-lg">login</span>
            </button>
        </form>

        <div class="relative flex items-center py-6">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="flex-shrink-0 mx-4 text-xs text-gray-400 uppercase tracking-wider">Atau</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <p class="text-center text-gray-600 text-sm">
            Belum punya akun? <a href="register.php" class="font-bold text-[#00652c] hover:underline">Daftar Sekarang</a>
        </p>
    </div>

    <div class="hidden md:flex w-1/2 bg-gradient-to-br from-[#004d22] to-[#00652c] relative items-center justify-center p-12 overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=2070" class="w-full h-full object-cover" alt="Background">
        </div>
        <div class="relative z-10 text-center">
            <div class="w-20 h-20 bg-green-300 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <span class="material-symbols-outlined text-4xl text-[#004d22]">eco</span>
            </div>
            <h2 class="text-3xl font-bold text-white mb-8 leading-tight">Bersama Mewujudkan Kota yang Bersih dan Sehat.</h2>
            <div class="flex gap-4 text-left">
                <div class="bg-white/10 backdrop-blur border border-white/20 p-4 rounded-xl flex-1">
                    <span class="material-symbols-outlined text-green-300 mb-2">add_a_photo</span>
                    <h3 class="text-white font-bold text-sm">Lapor Cepat</h3>
                    <p class="text-white/70 text-xs mt-1">Foto dan kirim laporan sampah liar dalam hitungan detik.</p>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/20 p-4 rounded-xl flex-1">
                    <span class="material-symbols-outlined text-green-300 mb-2">track_changes</span>
                    <h3 class="text-white font-bold text-sm">Pantau Status</h3>
                    <p class="text-white/70 text-xs mt-1">Ikuti perkembangan laporan Anda secara real-time.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>