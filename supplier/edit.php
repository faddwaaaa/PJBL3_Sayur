<?php
require "../koneksi.php";

$id_supp = $_GET['id_supplier'];
$sql = "SELECT * FROM supplier WHERE id_supplier = '$id_supp' ";
$query = mysqli_query($koneksi, $sql);

while($supp = mysqli_fetch_assoc($query)) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>
</head>
<body>
    <h1>Edit Supplier Toko Sayur</h1>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_supplier" value="<?= $supp['id_supplier']; ?>">
        <label>Nama Pelanggan :</label>
        <input type="text" name="nama_supplier" value="<?= $supp['nama_supplier']; ?>"><br><br>

        <label>Alamat :</label>
        <input type="text" name="alamat" value="<?= $supp['alamat']; ?>"><br><br>

        <label>No Telepon :</label>
        <input type="number" name="no_hp" value="<?= $supp['no_hp']; ?>"><br><br>

        <input type="submit" value="Edit">
    </form>
</body>
</html>
<?php } ?>