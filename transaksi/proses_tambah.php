<?php
require "../koneksi.php";

$id_sayur = $_POST['id_sayur'];
$id_pelanggan = $_POST['id_pelanggan'];
$jumlah = $_POST['jumlah'];

$sql = "INSERT INTO transaksi (id_sayur, id_pelanggan, jumlah)
        VALUES ('$id_sayur','$id_pelanggan','$jumlah')";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    $id_transaksi = mysqli_insert_id($koneksi);
    header("Location: cetak.php?id_transaksi=$id_transaksi");
    exit;
} else {
    echo "Gagal menambah transaksi";
}
?>
