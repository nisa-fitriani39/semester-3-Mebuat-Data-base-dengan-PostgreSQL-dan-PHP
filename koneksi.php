<?php
// Konfigurasi koneksi PostgreSQL
$host       = "localhost";
$port       = "5432";
$dbname     = "phpdatabaseportofolio"; // nama database kamu di pgAdmin
$user       = "postgres";              // ubah sesuai user kamu (cek dengan \du)
$password   = "nisa123";                  // ubah sesuai password PostgreSQL kamu

// Membuat koneksi
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

// Mengecek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . pg_last_error());
} else {
    echo "Koneksi ke database berhasil!";
}
?>
