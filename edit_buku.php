<?php
include "koneksi.php";

// Ambil ID buku dari URL
$id = $_GET['id'];

// Ambil data buku dari database
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "Data buku tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Data Buku</title>
    <link rel="stylesheet" href="gaya_buku.css">

    <script src="validasi_buku.js" defer></script>
</head>
<body>
<form name="f_buku" action="proses_simpan.php" method="post" onsubmit="return (typeof periksa === 'function') ? periksa() : true;">
    <table>
        <tr>
            <td colspan="2" align="center"><h3>FORM INPUT DATA BUKU</h3></td>
        </tr>
          <tr>
            <td><label for="judul">Judul buku</label></td>
            <td>: <input type="text" id="judul" name="txtjudul" class="kotak" size="25" required></td>
        </tr>
        <tr>
            <td><label for="nama">Nama Penulis</label></td>
            <td>: <input type="text" id="nama" name="txtpenulis" class="kotak" size="25" required></td>
        </tr>
        <tr>
            <td><label for="penerbit">Penerbit</label></td>
            <td>: <input type="text" id="penerbit" name="txtpenerbit" class="kotak" size="10" required></td>
        </tr>
        <tr>
            <td><label for="tahun_terbit">Tahun Terbit</label></td>
            <td>: <input type="text" id="tahun_terbit" name="txttahun_terbit" class="kotak" size="10" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center" style="padding-top:15px; padding-bottom:15px;">
                <input type="submit" value="update" onclick="window.location.href='lihat_buku.php'">
            </td>
        </tr>

</body>
</html>
