<?php
// proses_simpan.php
include 'koneksi.php';

// Ambil objek koneksi dari koneksi.php
$connection = $conn ?? $koneksi ?? null;
if (!($connection instanceof mysqli)) {
    die('Database connection not found.');
}

// Ambil dan bersihkan input
$judul    = trim($_POST['txtjudul'] ?? '');
$penulis       = trim($_POST['txtpenulis'] ?? '');
$penerbit      = trim($_POST['txtpenerbit'] ?? '');
$tahun_terbit  = trim($_POST['txttahun_terbit'] ?? '');

// Validasi sederhana
if ($judul === '' || $penulis === '' || $penerbit === '' || $tahun_terbit === '') {
    echo "<script>alert('Lengkapi semua field');window.location='tambah_buku.php';</script>";
    exit;
}

if (!ctype_digit($tahun_terbit)) {
    echo "<script>alert('Tahun terbit harus berupa angka');window.location='tambah_buku.php';</script>";
    exit;
}

$tahun_terbit_int = (int) $tahun_terbit;

// Cek apakah judul buku sudah ada
if ($stmt = $connection->prepare("SELECT 1 FROM buku WHERE judul = ? LIMIT 1")) {
    $stmt->bind_param('s', $judul);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo "<script>alert('Data sudah pernah dimasukan ke dalam tabel BUKU');window.location='tambah_buku.php';</script>";
        exit;
    }
    $stmt->close();
} else {
    echo "<script>alert('Error: " . $connection->error . "');window.location='tambah_buku.php';</script>";
    exit;
}

// Insert data
if ($stmt = $connection->prepare("INSERT INTO buku (judul, penulis, penerbit, tahun_terbit) VALUES (?, ?, ?, ?)")) {
    $stmt->bind_param('sssi', $judul, $penulis, $penerbit, $tahun_terbit_int);
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        echo "<script>alert('Data berhasil disimpan');window.location='tambah_buku.php';</script>";
        exit;
    }
}

echo "<script>alert('Gagal menyimpan data');window.location='tambah_buku.php';</script>";
exit;
?>