<?php
require "../koneksi.php";
$supplier = mysqli_query($koneksi, 'SELECT * FROM supplier');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sayur</title>
</head>
<body>
    <h2>Tambah Transaksi Toko Sayur</h2>
    <form action="proses_tambah.php" method="POST">
        <label>Sayuran :</label>
        <input type="text" name="nama_sayur"><br><br>

        <label>Supplier :</label>
        <select name="id_supplier">
            <?php while($supp = mysqli_fetch_assoc($supplier)) { ?>
                <option value="<?= $supp['id_supplier']; ?>"><?= $supp['nama_supplier']; ?></option>
            <?php } ?>
        </select><br><br>

        <label>Harga (Kg) :</label>
        <input type="number" name="harga_perkilo"><br><br>

        <label>Stok :</label>
        <input type="number" name="stok"><br><br>

        <input type="submit" value="Tambah">
    </form>
</body>
</html>