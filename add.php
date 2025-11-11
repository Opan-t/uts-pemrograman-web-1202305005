<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman Ruangan</title>

    <!-- SB Admin 2 CSS -->
    <link href="../startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../startbootstrap-sb-admin-2-gh-pages/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

<div class="container mt-5">

    <h3 class="text-gray-800 mb-4">Tambah Peminjaman Ruangan</h3>

    <div class="card shadow">
        <div class="card-body">

            <form method="post" action="add.php">

                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Peminjam</label>
                    <input type="text" name="peminjam" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" name="Submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?php
if (isset($_POST['Submit'])) {

    $nama_ruangan = $_POST['nama_ruangan'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $peminjam = $_POST['peminjam'];
    $keperluan = $_POST['keperluan'];

    include_once("config.php");

    $result = mysqli_query($mysqli,
        "INSERT INTO peminjaman(nama_ruangan,tanggal,waktu_mulai,waktu_selesai,peminjam,keperluan)
        VALUES('$nama_ruangan','$tanggal','$waktu_mulai','$waktu_selesai','$peminjam','$keperluan')"
    );

    echo "<script>
            alert('Data berhasil ditambahkan!');
            window.location='index.php';
          </script>";
}
?>

<!-- SB Admin 2 JS -->
<script src="../startbootstrap-sb-admin-2-gh-pages/vendor/jquery/jquery.min.js"></script>
<script src="../startbootstrap-sb-admin-2-gh-pages/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../startbootstrap-sb-admin-2-gh-pages/js/sb-admin-2.min.js"></script>

</body>
</html>
