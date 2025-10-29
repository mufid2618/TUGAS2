<?php // mulai blok PHP
require_once(__DIR__ ."/koneksi.php"); // memuat koneksi

if (!$koneksi) { // jika koneksi tidak valid
    die("Connection failed: " . mysqli_connect_error()); // hentikan dengan pesan error
}

echo "<br>"; // pemisah output

$id = $_GET['id'];

$sql = "DELETE FROM film WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()) { // eksekusi statement
    header("Location: index.php?created=1");; 
} else { // jika gagal
    echo "Gagal menghapus data: " . $stmt->error; // tampilkan error
}

$stmt->close(); // tutup statement
$koneksi->close(); // tutup koneksi
?> 