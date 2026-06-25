<?php
include 'koneksi.php';
$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'];
$total = $data['total'];

// Masukkan ke tabel pesanan di MySQL
$query = "INSERT INTO pesanan (user_email, total_bayar, status) VALUES ('$email', '$total', 'Pending')";
mysqli_query($conn, $query);
?>