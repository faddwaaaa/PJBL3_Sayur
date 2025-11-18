<?php
require "../koneksi.php";
$id_transaksi = $_GET['id_transaksi'];
$sql = "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi' ";
$query = mysqli_query($koneksi,$sql);

$sayuran = "SELECT * FROM sayuran";
$pelanggan = "SELECT * FROM pelanggan";
$qsayuran = mysqli_query($koneksi, $sayuran);
$qpelanggan = mysqli_query($koneksi, $pelanggan);

$trans = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="#">Toko Sayur</a>
  </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-3">Edit Transaksi</h3>

            <form action="proses_edit.php" method="POST">
                <input type="hidden" name="id_transaksi" value="<?= $trans['id_transaksi'] ?>">

                <div class="mb-3">
                    <label class="form-label">Sayuran</label>
                    <select name="id_sayur" class="form-select">
                        <?php while($s = mysqli_fetch_assoc($qsayuran)) { ?>
                            <option value="<?= $s['id_sayur'] ?>"
                                <?= $trans['id_sayur'] == $s['id_sayur'] ? 'selected' : '' ?>>
                                <?= $s['nama_sayur'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-select">
                        <?php while($p = mysqli_fetch_assoc($qpelanggan)) { ?>
                            <option value="<?= $p['id_pelanggan'] ?>"
                                <?= $trans['id_pelanggan'] == $p['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= $p['nama_pelanggan'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah"
                        value="<?= $trans['jumlah'] ?>">
                </div>

                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Update</button>
            </form>

        </div>
    </div>

</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
