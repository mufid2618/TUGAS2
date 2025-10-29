<?php
require_once(__DIR__ . "/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = $_POST['id'];
    $judul     = $_POST['judul'];
    $genre     = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $tahun     = $_POST['tahun'];

    $sql = "UPDATE film SET judul = ?, genre = ?, sutradara = ?, tahun = ? WHERE id = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("sssii", $judul, $genre, $sutradara, $tahun, $id);

    if ($stmt->execute()) {
        header("Location: index.php?updated=1");
        exit;
    } else {
        echo "Gagal memperbarui data: " . $stmt->error;
    }

    $stmt->close();
    $koneksi->close();
} else {
    echo "Permintaan tidak valid.";
}
?>
