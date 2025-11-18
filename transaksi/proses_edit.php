<?php
require "../koneksi.php";
$id_transaksi = $_POST['id_transaksi'];
$id_sayur = $_POST['id_sayur'];
$id_pelanggan = $_POST['id_pelanggan'];

$jumlah = $_POST['jumlah'];

$sql = "UPDATE transaksi SET
        id_sayur = '$id_sayur',
        id_pelanggan = '$id_pelanggan',
        jumlah = '$jumlah'
        WHERE id_transaksi = '$id_transaksi' ";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header('location:index.php?edit=sukses');
} else {
    header('location:index.php?edit=gagal');
}
?>
