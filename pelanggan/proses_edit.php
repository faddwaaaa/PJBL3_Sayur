<?php
require "../koneksi.php";

$id_pelanggan = $_POST['id_pelanggan'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$no_hp = $_POST['no_hp'];

$sql = "UPDATE pelanggan 
        SET nama_pelanggan = '$nama_pelanggan', no_hp = '$no_hp' 
        WHERE id_pelanggan = '$id_pelanggan' ";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?edit=sukses");
} else {
    header("location:index.php?edit=gagal");
}
?>