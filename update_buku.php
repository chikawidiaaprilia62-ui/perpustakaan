<?php
include "koneksi.php";

$id     = $_POST['id_buku'];
$judul  = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];

$query = mysqli_query($koneksi, "UPDATE buku SET 
        judul='$judul',
        penulis='$penulis',
        penerbit='$penerbit',
        tahun_terbit='$tahun_terbit'
        WHERE id_buku='$id'
");

if ($query) {
    echo "<script>
            alert('Data buku berhasil diupdate!');
            window.location.href='lihat_buku.php';
          </script>";
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>
