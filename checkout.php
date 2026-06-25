function checkout() {
    let dataPesanan = {
        email: "pembeli@gmail.com",
        total: 50000
    };

    fetch('simpan-pesanan.php', {
        method: 'POST',
        body: JSON.stringify(dataPesanan)
    }).then(() => {
        alert('Checkout berhasil!');
    });
}