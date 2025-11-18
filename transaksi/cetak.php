<?php
require "../koneksi.php";

$id_transaksi = $_GET['id_transaksi'];

$sql = "SELECT transaksi.*, sayuran.nama_sayur, sayuran.harga_perkilo, pelanggan.nama_pelanggan 
    FROM transaksi
    JOIN sayuran ON transaksi.id_sayur = sayuran.id_sayur
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    WHERE transaksi.id_transaksi = '$id_transaksi'";

$q = mysqli_query($koneksi, $sql);
$d = mysqli_fetch_assoc($q);

$total = $d['harga_perkilo'] * $d['jumlah'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Struk Transaksi</title>

<style>
body {
    font-family: Arial, sans-serif;
    font-size: 14px;
}
#struk {
    width: 260px;
    padding: 10px;
}
h3 {
    text-align: center;
}
hr {
    border: none;
    border-top: 1px dotted #000;
}
</style>

</head>
<body onload="window.print()">

<div id="struk">
    <h3>STRUK TOKO SAYUR</h3>
    <hr>

    Tanggal : <?= $d['tgl_transaksi']; ?><br>
    ID Transaksi : <?= $d['id_transaksi']; ?><br>
    Pelanggan : <?= $d['nama_pelanggan']; ?><br>

    <hr>

    SAYUR : <?= $d['nama_sayur']; ?><br>
    Harga : Rp <?= number_format($d['harga_perkilo']); ?><br>
    Jumlah : <?= $d['jumlah']; ?> Kg<br>

    <hr>

    <b>Total Bayar : Rp <?= number_format($total); ?></b>

    <hr>
    <center>Terima kasih sudah berbelanja!</center>
</div>

</body>
</html>
