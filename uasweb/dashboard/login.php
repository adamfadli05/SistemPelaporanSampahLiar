<?php
session_start();
require '../koneksi.php'; // Memanggil koneksi di folder luar

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("Location: index.php");
    else header("Location: ../index.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cek Admin di Database
    $q_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
    
    if (mysqli_num_rows($q_admin) > 0) {
        $data = mysqli_fetch_assoc($q_admin);
        
        // JALUR DARURAT TERBARU: Mendukung password_hash, MD5 (bawaan phpmyadmin), dan teks biasa (plain)
        if (password_verify($password, $data['password']) || md5($password) == $data['password'] || $password == $data['password']) {
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['role'] = 'admin';
            
            session_write_close(); // FIX: Mengunci session agar tidak hilang saat redirect
            header("Location: index.php");
            exit;
        } else {
            $error = "Kata sandi salah!";
        }
    } else {
        $error = "Username tidak ditemukan di database!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SPSL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Public Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8f9ff] min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 text-[#00652c] rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Portal Admin SPSL</h1>
            <p class="text-sm text-gray-500 mt-1">Silakan masuk untuk mengelola laporan</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 px-4 py-3 rounded-lg text-sm mb-6 text-center font-semibold">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                <input type="text" name="username" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c] focus:ring-1 focus:ring-[#00652c]" placeholder="Masukkan username" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00652c] focus:ring-1 focus:ring-[#00652c]" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="w-full bg-[#00652c] text-white font-bold py-3 rounded-lg hover:bg-green-800 transition-colors mt-2">
                Masuk ke Dashboard
            </button>
            <div class="text-center mt-4">
                <a href="../index.php" class="text-sm text-gray-500 hover:text-[#00652c] font-semibold">← Kembali ke Halaman Warga</a>
            </div>
        </form>
    </div>
</body>
</html>