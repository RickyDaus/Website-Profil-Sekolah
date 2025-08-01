<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM berita WHERE id = $id";
$result = mysqli_query($conn, $query);
$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    echo "Berita tidak ditemukan.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = mysqli_real_escape_string($conn, $_POST["judul"]);
    $isi = mysqli_real_escape_string($conn, $_POST["isi"]);

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_dir = "../assets/img/";
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    } else {
        $gambar = $berita['gambar'];
    }

    $query = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambar' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal mengupdate berita: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Edit Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Style & Font -->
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
        img.preview {
            max-height: 60px;
            border-radius: 6px;
            margin-top: 5px;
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
      <a href="dashboard.php" class="btn btn-light me-2">← Dashboard</a>
      <a href="../logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Edit Berita -->
<div class="card p-4">
  <h3 class="text-center mb-4">Edit Berita</h3>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul Berita</label>
      <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($berita['judul']) ?>" required />
    </div>

    <div class="mb-3">
      <label for="isi" class="form-label">Isi Berita</label>
      <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($berita['isi']) ?></textarea>
    </div>

    <div class="mb-3">
      <label for="gambar" class="form-label">Ganti Gambar (opsional)</label>
      <input type="file" name="gambar" class="form-control" />
      <?php if ($berita['gambar']): ?>
        <div>
          <small>Gambar Saat Ini:</small><br>
          <img src="../assets/img/<?= htmlspecialchars($berita['gambar']) ?>" alt="Gambar Berita" class="preview" />
        </div>
      <?php endif; ?>
    </div>

    <div class="d-flex justify-content-between">
      <a href="dashboard.php" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
