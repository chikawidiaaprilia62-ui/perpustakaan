<?php
include "koneksi.php";

$id = $_GET['id'];  // Ambil id buku dari URL

$query = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");

if ($query) {
    echo "<script>
            alert('Data buku berhasil dihapus!');
            window.location.href='lihat_buku.php';
          </script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
