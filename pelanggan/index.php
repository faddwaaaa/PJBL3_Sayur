<?php
require "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$no = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan</title>
</head>
<body>
    <h2>Data Pelanggan Toko Sayur</h2>
    <a href="tambah.php"><button>Tambah Pelanggan</button></a>
    <br><br>
    <table border="1">
        <tr>        
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php while($pelanggan = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $pelanggan['nama_pelanggan'] ?></td>
                <td><?= $pelanggan['no_hp'] ?></td>
                <td>
                    <a href="edit.php?id_pelanggan=<?= $pelanggan['id_pelanggan']; ?>"><button>Edit</button></a> | 
                    <a href="hapus.php?id_pelanggan=<?= $pelanggan['id_pelanggan']; ?>"><button>Hapus</button></a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="../sayur/index.php"><button>Sayuran</button></a> | 
        <a href="../supplier/index.php"><button>Supplier</button></a> | 
        <a href="../transaksi/index.php"><button>Transaksi</button></a>
</body>
</html>