<?php
include_once("config.php");

// cek apakah parameter id tersedia
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // hapus data berdasarkan id
    $delete = mysqli_query($mysqli, "DELETE FROM peminjaman WHERE id=$id");

    if($delete){
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location='index.php';
              </script>";
    }

} else {
    // jika id tidak tersedia
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='index.php';
          </script>";
}
?>
