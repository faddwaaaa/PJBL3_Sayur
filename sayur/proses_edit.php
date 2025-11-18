<?php
require "../koneksi.php";
$id_sayur = $_POST['id_sayur'];
$id_supplier = $_POST['id_supplier'];

$nama_sayur = $_POST['nama_sayur'];
$harga = $_POST['harga_perkilo'];
$stok = $_POST['stok'];

$sql = "UPDATE sayuran SET
        id_supplier = '$id_supplier',
        nama_sayur = '$nama_sayur',
        harga_perkilo = '$harga',
        stok = '$stok' WHERE id_sayur = '$id_sayur' ";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header('location:index.php?edit=sukses');
} else {
    header('location:index.php?edit=gagal');
}
?>