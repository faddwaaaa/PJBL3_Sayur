<?php
require "../koneksi.php";

$id_pelanggan = $_GET['id_pelanggan'];
$sql = "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_pelanggan' ";
$query = mysqli_query($koneksi, $sql);

while($pelanggan = mysqli_fetch_assoc($query)) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
</head>
<body>
    <h1>Edit Pelanggan Toko Sayur</h1>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_pelanggan" value="<?= $pelanggan['id_pelanggan']; ?>">
        <label>Nama Pelanggan :</label>
        <input type="text" name="nama_pelanggan" value="<?= $pelanggan['nama_pelanggan']; ?>"><br><br>

        <label>No Telepon :</label>
        <input type="number" name="no_hp" value="<?= $pelanggan['no_hp']; ?>"><br><br>

        <input type="submit" value="Edit">
    </form>
</body>
</html>
<?php } ?>