<?php
// Menghubungkan ke database MySQL
$host = "localhost";
$user = "root";     // Default user XAMPP
$pass = "";         // Default password XAMPP kosong
$db   = "toko_online"; // Pastikan nama database sama dengan yang kamu buat tadi

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}