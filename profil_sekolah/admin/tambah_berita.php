<?php
session_start();
include '../config/koneksi.php';

// Cek login & role
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Proses jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = mysqli_real_escape_string($conn, $_POST["judul"]);
    $isi = mysqli_real_escape_string($conn, $_POST["isi"]);
    
    $gambar = '';
    if ($_FILES['gambar']['name']) {
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_dir = "../assets/img/";
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $query = "INSERT INTO berita (judul, isi, gambar) VALUES ('$judul', '$isi', '$gambar')";
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal menyimpan berita: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Tambah Berita</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap & Poppins -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/style.css" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .card {
      max-width: 700px;
      margin: 60px auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .form-label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="../index.php">
      <img src="../assets/img/logo.png" alt="Logo" width="40" class="me-2" />
      <span class="fw-bold">SMKN 64 Jakarta</span>
    </a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-light me-2">← Kembali</a>
      <a href="../logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Tambah Berita -->
<div class="card p-4">
  <h3 class="text-center mb-4">Tambah Berita Baru</h3>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Berita</label>
      <input type="text" name="judul" class="form-control" required />
    </div>

    <div class="mb-3">
      <label for="isi" class="form-label">Isi Berita</label>
      <textarea name="isi" class="form-control" rows="6" required></textarea>
    </div>

    <div class="mb-3">
      <label for="gambar" class="form-label">Gambar (opsional)</label>
      <input type="file" name="gambar" class="form-control" />
    </div>

    <div class="d-flex justify-content-between">
      <a href="dashboard.php" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan Berita</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
