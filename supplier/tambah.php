<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier</title>
</head>
<body>
    <h2>Tambah Supplier Toko Sayur</h2>
    <form action="proses_tambah.php" method="POST">
        <label>Nama Supplier :</label>
        <input type="text" name="nama_supplier"><br><br>

        <label>Alamat :</label>
        <input type="text" name="alamat"><br><br>

        <label>No Telepon :</label>
        <input type="number" name="no_hp"><br><br>

        <input type="submit" value="Tambah">
    </form>
</body>
</html>