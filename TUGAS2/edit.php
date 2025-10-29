<?php
require_once(__DIR__ . "/koneksi.php");

// 1. Ambil id dari URL
if (!isset($_GET['id'])) {
    die("ID film tidak ditemukan!");
}

$id = $_GET['id'];

// 2. Ambil data film berdasarkan ID
$sql = "SELECT * FROM film WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Film tidak ditemukan!");
}

$film = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>EDIT FILM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body style="background-color: darkseagreen" >
    <nav class="navbar navbar-expand-lg bg-success text-white">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="#">Manajemen Film</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="tambah.php">Tambah Film</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Edit Film</h3>

                        <form action="update.php" method="POST">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($film['id']); ?>">

                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Film</label>
                                <input type="text" class="form-control" name="judul" id="judul"
                                    value="<?= htmlspecialchars($film['judul']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <select class="form-select" name="genre" id="genre" required>
                                    <option value="" disabled>Pilih Genre</option>
                                    <option value="romance" <?= ($film['genre'] == 'romance') ? 'selected' : ''; ?>>Romance
                                    </option>
                                    <option value="action" <?= ($film['genre'] == 'action') ? 'selected' : ''; ?>>Action
                                    </option>
                                    <option value="horror" <?= ($film['genre'] == 'horror') ? 'selected' : ''; ?>>Horror
                                    </option>
                                    <option value="comedy" <?= ($film['genre'] == 'comedy') ? 'selected' : ''; ?>>Comedy
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="sutradara" class="form-label">Sutradara</label>
                                <input type="text" class="form-control" name="sutradara" id="sutradara"
                                    value="<?= htmlspecialchars($film['sutradara']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" name="tahun" id="tahun" min="1888" max="2025"
                                    value="<?= htmlspecialchars($film['tahun']); ?>" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-sm px-3">Update</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>