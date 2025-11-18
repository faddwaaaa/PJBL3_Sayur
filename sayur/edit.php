<?php
require "../koneksi.php";
$id_sayur = $_GET['id_sayur'];
$sql = "SELECT * FROM sayuran WHERE id_sayur = '$id_sayur' ";
$query = mysqli_query($koneksi,$sql);

$supplier = "SELECT * FROM supplier";
$qsupplier = mysqli_query($koneksi, $supplier);

while($sayur = mysqli_fetch_assoc($query)) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sayur</title>
</head>
<body>
    <h2>Edit Sayur Toko Sayur</h2>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_sayur" value="<?= $sayur['id_sayur'] ?>">
        <label>Sayuran :</label>
        <input type="text" name="nama_sayur" value="<?= $sayur['nama_sayur'] ?>"><br><br>

        <label>Nama Supplier :</label><br>
        <select name="id_supplier">
            <?php while($s = mysqli_fetch_assoc($qsupplier)) { ?>
                <option value="<?= $s['id_supplier'] ?>"
                <?= $sayur['id_supplier'] == $s['id_supplier'] ? 'selected' : ''?>>
                <?= $s['nama_supplier'] ?></option>
            <?php } ?>
        </select><br><br>

        <label>Harga (Kg) :</label>
        <input type="number" name="harga_perkilo" value="<?= $sayur['harga_perkilo'] ?>"><br><br>

        <label>Stok :</label>
        <input type="number" name="stok" value="<?= $sayur['stok'] ?>"><br><br>

        <br>
        <input type="submit" value="Edit">
    </form>
</body>
</html>
<?php } ?>