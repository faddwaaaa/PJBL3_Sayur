<?php
require "../koneksi.php";
$id_supp = $_POST['id_supplier'];

$nama_sayur = $_POST['nama_sayur'];
$harga = $_POST['harga_perkilo'];
$stok = $_POST['stok'];

$sql = "INSERT INTO sayuran (id_supplier, nama_sayur, harga_perkilo, stok)
        VALUES
        ('$id_supp','$nama_sayur','$harga','$stok')";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header('location:index.php?tambah=sukses');
} else {
    header('location:index.php?tambah=gagal');
}
?>