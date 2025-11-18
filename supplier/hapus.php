<?php
require "../koneksi.php";
$id_supp = $_GET['id_supplier'];
$sql = "DELETE FROM supplier WHERE id_supplier = '$id_supp' ";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?hapus=sukses");
} else {
    header("location:index.php?hapus=gagal");
}
?>