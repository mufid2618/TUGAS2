<?php require_once __DIR__ . '.../koneksi.php';

$query = "SELECT * FROM film";
$film = mysqli_query($koneksi, $query);
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-success text-white">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#"><strong>Manajemen Film</strong></a>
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

  <div class="container mt-4">
    <h1>Selamat Datang di Manajemen Film</h1>
    <p><strong>Ini adalah daftar film anda.</strong></p>


    <div class="row align-items-start">
      <div class="col-md-7">
        <table class="table table-bordered">
          <thead class="table-success">
            <tr>
              <th scope="col">No</th>
              <th scope="col">Judul Film</th>
              <th scope="col">Genre</th>
              <th scope="col">Tahun Rilis</th>
              <th scope="col">Sutradara</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (mysqli_num_rows($film) > 0) {
              $no = 1;
              while ($row = mysqli_fetch_assoc($film)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['judul']}</td>
                        <td>{$row['genre']}</td>
                        <td>{$row['tahun']}</td>
                        <td>{$row['sutradara']}</td>
                        <td>
                          <a href='edit.php?id={$row['id']}' class='btn btn-primary btn-sm mb-2'>Edit</a>
                          <br>
                          <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah kamu yakin ingin menghapus film ini?\")'>Delete</a>
                        </td>
                      </tr>";
                $no++;
              }
            } else {
              echo "<tr><td colspan='6' class='text-center'>Tidak ada data film</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <div class="col-md-5 text-center">
        <img src="image.png" alt="gambar role film" class="img-fluid rounded " style="max-height:400px;">

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>