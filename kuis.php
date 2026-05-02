<?php
$nama_toko = "Toko Manuk Pak Jono";
function hitungTotal($harga) {
    global $nama_toko;

    echo "<h2> Selamat Datang di $nama_toko </h2> ";
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;
    echo "Transaksi Ke-$jumlah_transaksi <br>";
    echo "Harga barang Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "<hr>";
}
hitungTotal(10000);
hitungTotal(20000);
hitungTotal(30000);
?>