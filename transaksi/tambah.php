<?php
require "../koneksi.php";
$sayur = mysqli_query($koneksi, 'SELECT * FROM sayuran');
$pelanggan = mysqli_query($koneksi, 'SELECT * FROM pelanggan');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>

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

            <h3 class="mb-3">Tambah Transaksi</h3>

            <form action="proses_tambah.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Sayur</label>
                    <select name="id_sayur" class="form-select">
                        <?php while($s = mysqli_fetch_assoc($sayur)) { ?>
                            <option value="<?= $s['id_sayur']; ?>"><?= $s['nama_sayur']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-select">
                        <?php while($p = mysqli_fetch_assoc($pelanggan)) { ?>
                            <option value="<?= $p['id_pelanggan']; ?>"><?= $p['nama_pelanggan']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah (Kg)</label>
                    <input type="number" class="form-control" name="jumlah" required>
                </div>

                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Tambah</button>

            </form>

        </div>
    </div>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
