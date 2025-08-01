<?php
session_start();
include 'config/koneksi.php';

// Ambil data berita
$query = "SELECT * FROM berita ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Berita - SMKN 64 Jakarta</title>

  <!-- Bootstrap & Poppins -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  
  <style>
    .fab {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .fab:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }
    
    .news-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      overflow: hidden;
    }
    
    .news-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .news-image {
      height: 200px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }
    
    .news-card:hover .news-image {
      transform: scale(1.05);
    }
    
    .news-date {
      background: linear-gradient(135deg, #007bff, #0056b3);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    
    .hero-section {
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
      color: white;
      padding: 60px 0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/img/logo.png" alt="Logo" width="40" class="me-2" />
      <span class="fw-bold">SMKN 64 Jakarta</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link active" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item">
            <a class="btn btn-light text-primary ms-2 px-3 py-1 rounded-pill fw-semibold" href="logout.php">Logout (<?= $_SESSION['username'] ?>)</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="btn btn-light text-primary ms-2 px-3 py-1 rounded-pill fw-semibold" href="login.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h1 class="display-5 fw-bold mb-3">
          <i class="bi bi-newspaper me-3"></i>Berita Sekolah
        </h1>
        <p class="lead mb-4">
          Ikuti perkembangan terbaru dan informasi penting dari SMK Negeri 64 Jakarta
        </p>
      </div>
      <div class="col-lg-4 text-end">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="admin/dashboard.php" class="btn btn-light btn-lg px-4 py-2">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Konten Berita -->
<section class="py-5">
  <div class="container">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="col-lg-6 col-xl-4">
            <article class="card news-card h-100 shadow-sm">
              <?php if (!empty($row['gambar'])): ?>
                <div class="position-relative overflow-hidden">
                  <img src="assets/img/<?= htmlspecialchars($row['gambar']) ?>" 
                       class="card-img-top news-image" 
                       alt="<?= htmlspecialchars($row['judul']) ?>" />
                  <div class="position-absolute top-0 start-0 m-3">
                    <span class="news-date">
                      <i class="bi bi-calendar-event"></i>
                      <?= date('d M Y', strtotime($row['tanggal'])) ?>
                    </span>
                  </div>
                </div>
              <?php else: ?>
                <div class="card-header bg-primary text-white py-3">
                  <div class="d-flex align-items-center justify-content-between">
                    <i class="bi bi-newspaper fs-4"></i>
                    <span class="badge bg-light text-primary">
                      <?= date('d M Y', strtotime($row['tanggal'])) ?>
                    </span>
                  </div>
                </div>
              <?php endif; ?>
              
              <div class="card-body d-flex flex-column p-4">
                <h5 class="card-title fw-bold text-primary mb-3 lh-base">
                  <?= htmlspecialchars($row['judul']) ?>
                </h5>
                
                <p class="card-text text-muted lh-lg flex-grow-1">
                  <?= nl2br(htmlspecialchars(substr($row['isi'], 0, 150))) ?>
                  <?php if (strlen($row['isi']) > 150): ?>
                    <span class="text-primary">... selengkapnya</span>
                  <?php endif; ?>
                </p>
                
                <?php if (empty($row['gambar'])): ?>
                  <div class="mt-auto pt-3 border-top">
                    <small class="text-muted d-flex align-items-center">
                      <i class="bi bi-calendar-event me-2"></i>
                      Dipublikasikan <?= date('d M Y', strtotime($row['tanggal'])) ?>
                    </small>
                  </div>
                <?php endif; ?>
                
                <div class="mt-3">
                  <a href="#" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-right me-1"></i>Baca Selengkapnya
                  </a>
                </div>
              </div>
            </article>
          </div>
        <?php endwhile; ?>
      </div>
      
      <!-- Pagination (jika diperlukan nanti) -->
      <div class="row mt-5">
        <div class="col-12 text-center">
          <p class="text-muted">
            <i class="bi bi-info-circle me-2"></i>
            Menampilkan <?= mysqli_num_rows($result) ?> berita terbaru
          </p>
        </div>
      </div>
      
    <?php else: ?>
      <div class="row">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
              <div class="mb-4">
                <i class="bi bi-newspaper text-muted" style="font-size: 4rem;"></i>
              </div>
              <h4 class="text-muted mb-3">Belum Ada Berita</h4>
              <p class="text-muted">
                Saat ini belum ada berita yang dipublikasikan. Silakan kembali lagi nanti untuk mendapatkan informasi terbaru.
              </p>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <div class="mt-4">
                  <a href="admin/dashboard.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Berita Pertama
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Floating Action Button untuk Admin -->
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
  <a href="admin/dashboard.php" class="fab btn btn-success" title="Kelola Berita">
    <i class="bi bi-plus fs-4"></i>
  </a>
<?php endif; ?>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
  <div class="container text-center">
    <div class="row">
      <div class="col-12">
        <p class="mb-2">© 2025 SMK Negeri 64 Jakarta. All rights reserved.</p>
        <p class="mb-0 small text-muted">
          <i class="bi bi-geo-alt me-1"></i>Jakarta, Indonesia
        </p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>