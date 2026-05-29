<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sampah_liar";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>