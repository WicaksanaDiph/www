<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tangkap data informasi pelanggan & pembayaran
    $tgl = $_POST['tgl'];
    $konsumen = $_POST['konsumen'];
    $telp = $_POST['telp'];
    $ket = $_POST['ket'];
    $total = $_POST['total'];
    $diskon = $_POST['diskon'];
    $grandtotal = $_POST['grandtotal'];
    $bayar = $_POST['bayar'];
    $kembali = $_POST['kembali'];

    // Tangkap array keranjang belanja
    $keranjang = $_POST['keranjang'];

    // Membuat Kode Penjualan (Otomatis menggunakan format PJ-TahunBulanTanggal-JamMenitDetik)
    $kodepj = "PJ-" . date("Ymd-His");

    // 1. Simpan ke Tabel masterpenjualan
    $sql_master = "INSERT INTO masterpenjualan (kodepj, tgl, customerName, phoneNum, ket, total, diskon, grandtotal) 
                   VALUES ('$kodepj', '$tgl', '$konsumen', '$telp', '$ket', '$total', '$diskon', '$grandtotal')";

    if ($conn->query($sql_master) === TRUE) {

        // 2. Looping (Ulangi) untuk menyimpan setiap barang di keranjang ke tabel detailpj
        foreach ($keranjang as $item) {
            $kode_brg = $item['kode'];
            $nama_brg = $item['nama'];
            $harga = $item['harga'];
            $qty = $item['qty'];
            $satuan = $item['satuan'];
            $subtotal = $item['subtotal'];

            $sql_detail = "INSERT INTO detailpj (kodepj, kode, nama, hjual, qty, satuan, subtotal) 
                           VALUES ('$kodepj', '$kode_brg', '$nama_brg', '$harga', '$qty', '$satuan', '$subtotal')";

            // Eksekusi tiap baris
            $conn->query($sql_detail);
        }

        // Pesan yang akan ditangkap oleh alert(response) di JavaScript
        echo "Transaksi Sukses! Kode Penjualan: " . $kodepj;
    } else {
        echo "Error Master: " . $conn->error;
    }
}
$conn->close();
?>