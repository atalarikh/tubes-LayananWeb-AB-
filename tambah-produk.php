<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Admin</title>
    <style>
        body { margin: 0; background-color: #d1d5db; display: flex; justify-content: center; align-items: center; min-height: 100vh; font-family: sans-serif; }
        .mobile-frame { width: 390px; height: 844px; background: white; padding: 60px 20px 20px 20px; border: 14px solid #1a1a1a; border-radius: 45px; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.3); overflow-y: auto; box-sizing: border-box; }
        .mobile-frame::before { content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 120px; height: 32px; background-color: #1a1a1a; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; z-index: 999; }
        .header { font-weight: bold; cursor: pointer; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #000; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="mobile-frame">
        <div class="header" onclick="window.location.href='admin.html'">⬅️ Kembali ke Dashboard</div>
        <h2>Tambah Produk Baru</h2>
        
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="text" name="img" placeholder="Link URL Gambar" required>
            <button type="submit" name="submit">Upload Produk</button>
        </form>

        <?php
        include 'koneksi.php'; // Menghubungkan ke database

        if(isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $harga = $_POST['harga'];
            $img = $_POST['img'];

            // Query simpan ke database
            $query = "INSERT INTO produk (nama, harga, gambar) VALUES ('$nama', '$harga', '$img')";
            
            if(mysqli_query($conn, $query)) {
                echo "<p style='color:green; text-align:center;'>Produk berhasil disimpan!</p>";
            } else {
                echo "<p style='color:red; text-align:center;'>Gagal: " . mysqli_error($conn) . "</p>";
            }
        }
        ?>
    </div>
</body>

    <script>
        function simpanProduk() {
            const nama = document.getElementById('nama').value;
            const harga = parseInt(document.getElementById('harga').value);
            const img = document.getElementById('img').value;

            if(!nama || !harga || !img) { alert("Isi semua data!"); return; }

            let produk = JSON.parse(localStorage.getItem('daftarProduk')) || [];
            produk.push({ name: nama, price: harga, img: img, rating: 5, sold: 0 });
            
            localStorage.setItem('daftarProduk', JSON.stringify(produk));
            alert("Produk berhasil diupload!");
            window.location.href = 'admin.html';
        }
    </script>
</body>
</html>