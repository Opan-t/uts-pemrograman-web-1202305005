<?php
include_once("config.php");

$id = $_GET['id'];
$result = mysqli_query($mysqli, "SELECT * FROM peminjaman WHERE id=$id");

while ($data = mysqli_fetch_array($result)) {
    $nama_ruangan = $data['nama_ruangan'];
    $tanggal = $data['tanggal'];
    $waktu_mulai = $data['waktu_mulai'];
    $waktu_selesai = $data['waktu_selesai'];
    $peminjam = $data['peminjam'];
    $keperluan = $data['keperluan'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Peminjaman</title>

    <link href="../startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../startbootstrap-sb-admin-2-gh-pages/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h3 class="text-gray-800 mb-4">Edit Peminjaman Ruangan</h3>

    <div class="card shadow">
        <div class="card-body">

            <form method="post" action="edit.php">

                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" class="form-control" value="<?= $nama_ruangan ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                </div>

                <div class="form-group">
                    <label>Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" class="form-control" value="<?= $waktu_mulai ?>" required>
                </div>

                <div class="form-group">
                    <label>Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" class="form-control" value="<?= $waktu_selesai ?>" required>
                </div>

                <div class="form-group">
                    <label>Peminjam</label>
                    <input type="text" name="peminjam" class="form-control" value="<?= $peminjam ?>" required>
                </div>

                <div class="form-group">
                    <label>Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="3"><?= $keperluan ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Update
                </button>

                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?php
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nama_ruangan = $_POST['nama_ruangan'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $peminjam = $_POST['peminjam'];
    $keperluan = $_POST['keperluan'];

    mysqli_query($mysqli,
        "UPDATE peminjaman SET
            nama_ruangan='$nama_ruangan',
            tanggal='$tanggal',
            waktu_mulai='$waktu_mulai',
            waktu_selesai='$waktu_selesai',
            peminjam='$peminjam',
            keperluan='$keperluan'
        WHERE id=$id"
    );

    echo "<script>
            alert('Data berhasil diupdate!');
            window.location='index.php';
          </script>";
}
?>

<script src="../startbootstrap-sb-admin-2-gh-pages/vendor/jquery/jquery.min.js"></script>
<script src="../startbootstrap-sb-admin-2-gh-pages/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../startbootstrap-sb-admin-2-gh-pages/js/sb-admin-2.min.js"></script>

</body>
</html>
