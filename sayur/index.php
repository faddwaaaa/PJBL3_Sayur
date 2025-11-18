<?php
require "../koneksi.php";
$sql = "SELECT sayuran.*, supplier.nama_supplier 
        FROM sayuran
        JOIN supplier ON supplier.id_supplier = sayuran.id_supplier";
$query = mysqli_query($koneksi, $sql);
$no = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayuran</title>
</head>
<body>
    <h2>Data Sayuran</h2>
    <a href="tambah.php"><button>Tambah Sayuran</button></a>
    <br><br>
    <table border="1">
        <tr>        
            <th>No</th>
            <th>Sayuran</th>
            <th>Supplier</th>
            <th>Harga (PerKg)</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while($sayur = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $sayur['nama_sayur'] ?></td>
                <td><?= $sayur['nama_supplier'] ?></td>
                <td><?= $sayur['harga_perkilo'] ?></td>
                <td><?= $sayur['stok'] ?></td>
                <td>
                    <a href="edit.php?id_sayur=<?= $sayur['id_sayur']; ?>"><button>Edit</button></a> | 
                    <a href="hapus.php?id_sayur=<?= $sayur['id_sayur']; ?>"><button>Hapus</button></a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="../supplier/index.php"><button>Supplier</button></a> | 
        <a href="../transaksi/index.php"><button>Transaksi</button></a> | 
        <a href="../pelanggan/index.php"><button>Pelanggan</button></a>
</body>
</html>