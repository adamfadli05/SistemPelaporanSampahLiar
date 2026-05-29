<?php
require 'koneksi.php';
$pass = password_hash('admin123', PASSWORD_DEFAULT);
mysqli_query($koneksi, "UPDATE admin SET password='$pass' WHERE username='admin'");
echo "<h2>Password Berhasil Direset!</h2>";
echo "Silakan kembali ke halaman login dan gunakan:<br>";
echo "Username: <b>admin</b><br>";
echo "Password: <b>admin123</b>";
?>