<?php
require "../koneksi.php";

$nama_supp = $_POST['nama_supplier'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

$sql = "INSERT INTO supplier (nama_supplier, alamat, no_hp) 
        VALUES 
        ('$nama_supp','$alamat','$no_hp')";

$query = mysqli_query($koneksi, $sql);
if ($query) {
    header("location:index.php?tambah=sukses");
} else {
    header("location:index.php?tambah=gagal");
}
?>