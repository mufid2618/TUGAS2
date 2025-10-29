<?php
// Konfigurasi koneksi ke database
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "db_film"; 

// Membuat koneksi
$koneksi= mysqli_connect($servername, $username, $password, $dbname);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>