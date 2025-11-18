<?php
require "../koneksi.php";
$sql = "SELECT transaksi.*, sayuran.nama_sayur, pelanggan.nama_pelanggan
        FROM transaksi
        JOIN sayuran ON sayuran.id_sayur = transaksi.id_sayur
        JOIN pelanggan ON pelanggan.id_pelanggan = transaksi.id_pelanggan";
$query = mysqli_query($koneksi, $sql);
$no = 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-semibold" href="#">Toko Sayur</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav ms-auto">
        <a class="nav-link active" aria-current="page" href="index.php">Transaksi</a>
        <a class="nav-link" href="../sayur/index.php">Sayuran</a>
        <a class="nav-link" href="../pelanggan/index.php">Pelanggan</a>
        <a class="nav-link" href="../supplier/index.php">Supplier</a>
      </div>
    </div>

  </div>
</nav>


<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Transaksi</h3>
        <a href="tambah.php" class="btn btn-primary">Tambah Transaksi</a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Sayur</th>
                        <th>Pelanggan</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($tran = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $tran['nama_sayur']; ?></td>
                        <td><?= $tran['nama_pelanggan']; ?></td>
                        <td><?= $tran['jumlah']; ?></td>
                        <td><?= $tran['tgl_transaksi']; ?></td>
                        <td>
                            <a href="edit.php?id_transaksi=<?= $tran['id_transaksi']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id_transaksi=<?= $tran['id_transaksi']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<!-- JS BOOTSTRAP OFFLINE -->
<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
