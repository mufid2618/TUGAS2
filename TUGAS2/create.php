<?php 
require_once(__DIR__ . "/koneksi.php"); 

if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error()); 
}

echo "<br>"; 

$judul = $_POST['judul'];
$genre = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$tahun = $_POST['tahun'];

$sql = "INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)"; 
$stmt = $koneksi->prepare($sql); 
$stmt->bind_param("sssi",$judul, $genre, $sutradara, $tahun );

if ($stmt->execute()) { 
    header("Location: index.php?created=1");
} else { 
    echo "Gagal menambahkan data: " . $stmt->error;
}

$stmt->close(); // tutup statement
$koneksi->close(); // tutup koneksi
?>