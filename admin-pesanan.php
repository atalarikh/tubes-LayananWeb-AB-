<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM pesanan");
while($row = mysqli_fetch_assoc($query)) {
    echo "Pesanan dari: " . $row['user_email'] . "<br>";
    echo "Total: " . $row['total_bayar'] . "<br>";
    echo "Status: " . $row['status'] . "<hr>";
}
?>