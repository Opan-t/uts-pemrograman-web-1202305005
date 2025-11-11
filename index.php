<?php
include_once("config.php");
$result = mysqli_query($mysqli, "SELECT * FROM peminjaman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman Ruangan</title>

    <!-- SB Admin 2 CSS -->
    <link href="../startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../startbootstrap-sb-admin-2-gh-pages/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" class="p-4">

                <!-- Page Heading -->
                <h1 class="h3 mb-4 text-gray-800">Data Peminjaman Ruangan</h1>

                <a href="add.php" class="btn btn-primary mb-3">
                    <i class="fas fa-plus"></i> Tambah Peminjaman
                </a>

                <div class="card shadow">
                    <div class="card-body">

                        <?php if(mysqli_num_rows($result) == 0) { ?>
                            <div class="alert alert-warning" role="alert">
                                Belum ada data peminjaman. Silakan klik <a href="add.php" class="alert-link">Tambah Peminjaman</a>.
                            </div>
                        <?php } ?>

                        <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-primary">
                                    <th>No</th>
                                    <th>Ruangan</th>
                                    <th>Tanggal</th>
                                    <th>Mulai</th>
                                    <th>Selesai</th>
                                    <th>Peminjam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php  
                            $no = 1;
                            // reset pointer in case we already checked num_rows
                            mysqli_data_seek($result, 0);

                            while($row = mysqli_fetch_array($result)) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_ruangan']); ?></td>
                                    <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                    <td><?= htmlspecialchars($row['waktu_mulai']); ?></td>
                                    <td><?= htmlspecialchars($row['waktu_selesai']); ?></td>
                                    <td><?= htmlspecialchars($row['peminjam']); ?></td>
                                    <td>
                                        <a class="btn btn-warning btn-sm" href="edit.php?id=<?= urlencode($row['id']) ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <!-- Konfirmasi sebelum delete -->
                                        <a class="btn btn-danger btn-sm"
                                           href="delete.php?id=<?= urlencode($row['id']) ?>"
                                           onclick="return confirm('Yakin ingin menghapus peminjaman <?= addslashes(htmlspecialchars($row['nama_ruangan'])) ?> pada <?= htmlspecialchars($row['tanggal']) ?>, mulai <?= htmlspecialchars($row['waktu_mulai']) ?>?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SB Admin 2 JS -->
    <script src="../startbootstrap-sb-admin-2-gh-pages/vendor/jquery/jquery.min.js"></script>
    <script src="../startbootstrap-sb-admin-2-gh-pages/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../startbootstrap-sb-admin-2-gh-pages/js/sb-admin-2.min.js"></script>

</body>

</html>
