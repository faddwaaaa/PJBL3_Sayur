<?php
require "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM supplier");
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
    <a href="tambah.php"><button>Tambah Supplier</button></a>
    <br><br>
    <table border="1">
        <tr>        
            <th>No</th>
            <th>Supplier</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php while($supp = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $supp['nama_supplier'] ?></td>
                <td><?= $supp['alamat'] ?></td>
                <td><?= $supp['no_hp'] ?></td>
                <td>
                    <a href="edit.php?id_supplier=<?= $supp['id_supplier']; ?>"><button>Edit</button></a> | 
                    <a href="hapus.php?id_supplier=<?= $supp['id_supplier']; ?>"><button>Hapus</button></a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="../sayur/index.php"><button>Sayuran</button></a> | 
        <a href="../pelanggan/index.php"><button>Pelanggan</button></a> | 
        <a href="../transaksi/index.php"><button>Transaksi</button></a>
</body>
</html>