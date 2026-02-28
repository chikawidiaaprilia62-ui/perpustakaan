<?php
// konfigurasi koneksi
$DB_HOST = 'localhost';    // contoh: 'localhost'
$DB_USER = 'root';         // contoh: 'root'
$DB_PASS = '';             // contoh: 'password'
$DB_NAME = 'db_perpustakaan';  // nama database

// buat koneksi (host, user, pass, database)
$koneksi = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// periksa koneksi
if (!$koneksi) {
    die('Koneksi tidak berhasil: ' . mysqli_connect_error());
}

// set charset agar encoding aman
mysqli_set_charset($koneksi, 'utf8mb4');
?>