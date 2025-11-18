<?php
require "../koneksi.php";

$id_supp = $_POST['id_supplier'];
$nama_supp = $_POST['nama_supplier'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

$sql = "UPDATE supplier 
        SET nama_supplier = '$nama_supp', alamat = '$alamat', no_hp = '$no_hp' 
        WHERE id_supplier = '$id_supp' ";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?edit=sukses");
} else {
    header("location:index.php?edit=gagal");
}
?>