<?php
require "../koneksi.php";

$nama_pelanggan = $_POST['nama_pelanggan'];
$no_hp = $_POST['no_hp'];

$sql = "INSERT INTO pelanggan (nama_pelanggan, no_hp) 
        VALUES 
        ('$nama_pelanggan','$no_hp')";

$query = mysqli_query($koneksi, $sql);
if ($query) {
    header("location:index.php?tambah=sukses");
} else {
    header("location:index.php?tambah=gagal");
}
?>