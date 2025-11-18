<?php
require "../koneksi.php";
$id_sayur = $_GET['id_sayur'];
$sql = "DELETE FROM sayuran WHERE id_sayur = '$id_sayur' ";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?hapus=sukses");
} else {
    header("location:index.php?hapus=gagal");
}
?>