<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda - SMKN 64 Jakarta</title>

  <!-- Bootstrap & Poppins -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  
  <style>
    .hero {
      background: linear-gradient(rgba(0, 123, 255, 0.8), rgba(0, 86, 179, 0.8)), url('assets/img/sekolah.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      color: white;
      position: relative;
    }
    
    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1;
    }
    
    .hero .container {
      position: relative;
      z-index: 2;
    }
    
    .hero h1 {
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      animation: fadeInUp 1s ease-out;
    }
    
    .hero p {
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
      animation: fadeInUp 1s ease-out 0.3s both;
    }
    
    .hero .btn {
      animation: fadeInUp 1s ease-out 0.6s both;
      transition: all 0.3s ease;
    }
    
    .hero .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .card {
      transition: all 0.3s ease;
      border-radius: 15px;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .feature-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 1.5rem;
    }
    
    .contact-card {
      background: linear-gradient(135deg, #007bff, #0056b3);
      color: white;
    }
    
    .contact-card .card-body {
      padding: 2rem;
    }
    
    .section {
      padding: 80px 0;
    }
    
    .section-title {
      position: relative;
      margin-bottom: 3rem;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background: #007bff;
      border-radius: 2px;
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
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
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
<header class="hero text-center">
  <div class="container">
    <h1 class="display-4 fw-bold mb-4">Selamat Datang di Website Resmi</h1>
    <p class="display-6 fw-light mb-4">SMK Negeri 64 Jakarta</p>
    <p class="lead mb-5 mx-auto" style="max-width: 600px;">
      Mencetak generasi cerdas, terampil, dan berkarakter untuk masa depan yang gemilang
    </p>
    <a href="profil.php" class="btn btn-outline-light btn-lg px-5 py-3">
      <i class="bi bi-arrow-right-circle me-2"></i>Lihat Profil Sekolah
    </a>
  </div>
</header>

<!-- Tentang Sekolah -->
<section class="section bg-light text-center">
  <div class="container">
    <h2 class="section-title fw-bold text-primary">Tentang Sekolah Kami</h2>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <p class="lead text-muted lh-lg">
        Berikut versi kata-kata yang lebih menarik dan profesional untuk menggambarkan profil sekolah dan kompetensi keahliannya:
SMKN 64 Jakarta merupakan sekolah menengah kejuruan yang berfokus pada pengembangan teknologi informasi dan kreativitas digital. Kami membekali siswa dengan keterampilan siap pakai di dunia industri melalui dua program keahlian unggulan, yaitu:
Rekayasa Perangkat Lunak (RPL) Membangun kompetensi di bidang pemrograman, pengembangan aplikasi, dan solusi perangkat lunak inovatif.
Desain Komunikasi Visual (DKV) Mengasah kreativitas dalam desain grafis, branding, dan komunikasi visual berbasis teknologi
Dengan kurikulum berbasis industri dan fasilitas modern, SMKN 64 Jakarta siap mencetak generasi profesional yang kreatif, adaptif, dan unggul di era digital.
Kalau ingin versi lebih ringkas, informatif, atau formal, saya juga bisa bantu ubah. Mau disesuaikan untuk halaman profil atau brosur juga bisa.
        </p>
        <p class="text-muted">
          Dengan fasilitas modern dan tenaga pengajar berpengalaman, kami siap mengantarkan siswa menuju kesuksesan di dunia kerja dan pendidikan tinggi.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Fitur Unggulan -->
<section class="section text-center">
  <div class="container">
    <h2 class="section-title fw-bold text-primary mb-5">Fitur Website</h2>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="feature-icon bg-primary text-white">
              <i class="bi bi-building-fill"></i>
            </div>
            <h4 class="card-title fw-bold text-primary mb-3">Profil Sekolah</h4>
            <p class="card-text text-muted">
              Mengenal visi, misi, dan sejarah sekolah kami serta fasilitas pendukung pembelajaran.
            </p>
            <a href="profil.php" class="btn btn-outline-primary mt-3">
              <i class="bi bi-arrow-right me-1"></i>Selengkapnya
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="feature-icon bg-success text-white">
              <i class="bi bi-newspaper"></i>
            </div>
            <h4 class="card-title fw-bold text-primary mb-3">Berita Terbaru</h4>
            <p class="card-text text-muted">
              Update kegiatan dan informasi penting sekolah yang selalu terbaru untuk Anda.
            </p>
            <a href="berita.php" class="btn btn-outline-success mt-3">
              <i class="bi bi-arrow-right me-1"></i>Selengkapnya
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6">
        <div class="card h-100 border-0 shadow-sm contact-card">
          <div class="card-body text-white">
            <div class="d-flex align-items-start">
              <img src="assets/img/logo.png" alt="Logo" width="60" class="me-3 bg-white rounded p-2" />
              <div class="flex-grow-1">
                <h4 class="fw-bold mb-3">SMK Negeri 64 Jakarta</h4>
                <div class="contact-info">
                  <p class="mb-2">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Jl. Mpok Nori, RT.9/RW.3, Bambu Apus, Kec. Cipayung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13890
                  </p>
                  <p class="mb-2">
                    <i class="bi bi-telephone-fill me-2"></i>
                    08978891895
                  </p>
                  <p class="mb-3">
                    <i class="bi bi-envelope-fill me-2"></i>
                    info@smkn64jakarta.sch.id
                  </p>
                  <a href="kontak.php" class="btn btn-light text-primary fw-semibold">
                    <i class="bi bi-arrow-right me-1"></i>Hubungi Kami
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="section bg-light">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-lg-3 col-md-6">
        <div class="p-4">
          <div class="display-6 fw-bold text-primary mb-2">2</div>
          <h5 class="fw-bold mb-0">Jurusan</h5>
          <p class="text-muted small">RPL, DKV</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="p-4">
          <div class="display-6 fw-bold text-success mb-2">500+</div>
          <h5 class="fw-bold mb-0">Siswa Aktif</h5>
          <p class="text-muted small">Siswa berprestasi</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="p-4">
          <div class="display-6 fw-bold text-warning mb-2">10+</div>
          <h5 class="fw-bold mb-0">Guru & Staff</h5>
          <p class="text-muted small">Tenaga profesional</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="p-4">
          <div class="display-6 fw-bold text-info mb-2">5</div>
          <h5 class="fw-bold mb-0">Tahun Berdiri</h5>
          <p class="text-muted small">Sejak 2019</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="mb-0">© 2025 SMK Negeri 64 Jakarta. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="mb-0 small text-muted">
          <i class="bi bi-geo-alt me-1"></i>Jakarta, Indonesia
        </p>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>