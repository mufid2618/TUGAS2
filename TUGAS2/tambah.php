<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen FILM</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: darkseagreen" >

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
            <a class="nav-link text-white" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active text-white" href="tambah.php">Tambah Film</a>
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
            <h3 class="text-center mb-4">Tambah FILM</h3>
            <form action="create.php" method="POST">
              <div class="mb-3">
                <label for="judul" class="form-label">Judul Film</label>
                <input type="text" class="form-control" name="judul" id="judul" placeholder="Judul Film" required>
              </div>
              <div class="mb-3">
                <label for="genre" class="form-label">Genre</label>
                <select class="form-select" name="genre" id="genre" required>
                  <option value="" selected disabled>Pilih Genre</option>
                  <option value="romance">Romance</option>
                  <option value="action">Action</option>
                  <option value="horror">Horror</option>
                  <option value="comedy">Comedy</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="sutradara" class="form-label">Sutradara</label>
                <input type="text" class="form-control" name="sutradara" id="sutradara" placeholder="Sutradara"
                  required>
              </div>
              <div class="mb-3">
                <label for="tahun" class="form-label">Tahun</label>
                <input type="number" class="form-control" name="tahun" id="tahun" placeholder="Tahun" min="1888" max="2025" required>
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-success btn-sm">Tambah</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>