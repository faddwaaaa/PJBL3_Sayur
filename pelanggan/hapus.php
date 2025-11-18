<?php
require "../koneksi.php";
$id_pelanggan = $_GET['id_pelanggan'];
$sql = "DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan' ";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?hapus=sukses");
} else {
    header("location:index.php?hapus=gagal");
}
?>