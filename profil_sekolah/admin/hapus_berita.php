<?php
session_start();
include '../config/koneksi.php';

// Cek login & role
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Validasi ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

// Ambil data berita
$query = "SELECT * FROM berita WHERE id = $id";
$result = mysqli_query($conn, $query);
$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    echo "<h3>Berita tidak ditemukan.</h3>";
    exit();
}

// Hapus gambar jika ada
if (!empty($berita['gambar'])) {
    $gambar_path = "../assets/img/" . $berita['gambar'];
    if (file_exists($gambar_path)) {
        unlink($gambar_path);
    }
}

// Hapus dari database
$query = "DELETE FROM berita WHERE id = $id";
if (mysqli_query($conn, $query)) {
    header("Location: dashboard.php");
    exit();
} else {
    // Gagal menghapus - tampilkan pesan error dalam HTML
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Gagal Menghapus Berita</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: #f8f9fa;
                padding-top: 80px;
            }
        </style>
    </head>
    <body>
        <div class="container text-center">
            <h2 class="text-danger">Gagal menghapus berita!</h2>
            <p class="text-muted">Terjadi kesalahan saat menghapus data:</p>
            <div class="alert alert-danger"><?= mysqli_error($conn); ?></div>
            <a href="dashboard.php" class="btn btn-primary mt-3">Kembali ke Dashboard</a>
        </div>
    </body>
    </html>
    <?php
}
?>
