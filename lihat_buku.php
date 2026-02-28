<?php
include "koneksi.php";


$query = mysqli_query( mysql: $koneksi, query: "SELECT * FROM buku ORDER BY id_buku ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data buku</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #ccc;
        }
        h2 {
            text-align: center;
        }
        .btn {
            margin-left: 20px;
        }
    </style>
</head>

<body>

<h2>DATA BUKU</h2>

<table>
    <tr>
        <th>ID buku</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun terbit</th>
        <th>Aksi</th>
    </tr>

    <?php
    while ($data = mysqli_fetch_array( result: $query)) {
        echo "
        <tr>
            <td>{$data['id_buku']}</td>
            <td>{$data['judul']}</td>
            <td>{$data['penulis']}</td>
            <td>{$data['penerbit']}</td>
            <td>{$data['tahun_terbit']}</td>
              <td>
                <a href='edit_buku.php?id={$data['id_buku']}'>Edit</a> |
                <a href='hapus_buku.php?id={$data['id_buku']}' onclick=\"return confirm('Yakin ingin menghapus?')\">Delete</a>
            </td>
        </tr>";
    }
    ?>

</table>

<center>
    <button onclick="window.location='tambah_buku.php'">Tambah Buku</button>
    <button onclick="window.location='index.php'">Kembali</button>
</center>

</body>
</html>