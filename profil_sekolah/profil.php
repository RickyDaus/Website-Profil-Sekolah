<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Sekolah</title>

  <!-- Bootstrap & Poppins -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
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
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link active" href="profil.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item">
            <a class="btn btn-light text-primary ms-2 px-3 py-1 rounded-pill fw-semibold" href="logout.php">
              Logout (<?= $_SESSION['username'] ?>)
            </a>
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
<section class="section bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold text-primary mb-3">Profil Sekolah</h1>
      <p class="lead mx-auto" style="max-width: 700px;">
        SMK Negeri 64 Jakarta adalah sekolah menengah kejuruan unggulan yang berfokus pada pengembangan keterampilan teknologi informasi dan komunikasi.
      </p>
    </div>
  </div>
</section>

<!-- Visi Misi Section -->
<section class="section py-5">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-eye-fill text-primary fs-3 me-3"></i>
              <h3 class="card-title mb-0 text-primary">Visi</h3>
            </div>
            <p class="card-text fs-6 lh-lg">
              Menjadi sekolah kejuruan yang menghasilkan lulusan berkarakter, kompeten, dan siap bersaing di dunia kerja global.
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-bullseye text-primary fs-3 me-3"></i>
              <h3 class="card-title mb-0 text-primary">Misi</h3>
            </div>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Menyelenggarakan pendidikan berbasis teknologi dan kebutuhan industri.</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Menanamkan nilai-nilai kejujuran, disiplin, dan tanggung jawab.</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Mengembangkan potensi peserta didik secara optimal.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Sejarah & Fasilitas Section -->
<section class="section bg-light py-5">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-clock-history text-primary fs-3 me-3"></i>
              <h3 class="card-title mb-0 text-primary">Sejarah Sekolah</h3>
            </div>
            <p class="card-text fs-6 lh-lg">
              Didirikan pada tahun 2005, SMKN 64 Jakarta telah meluluskan ribuan siswa yang sukses di dunia kerja maupun melanjutkan ke perguruan tinggi. Tersedia jurusan RPL, TKJ, dan Multimedia.
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-building text-primary fs-3 me-3"></i>
              <h3 class="card-title mb-0 text-primary">Fasilitas</h3>
            </div>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Ruang kelas multimedia</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Laboratorium komputer modern</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>WiFi gratis untuk siswa</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Perpustakaan digital</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Lapangan olahraga dan masjid</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Guru & Staff Section -->
<section class="section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-6 fw-bold text-primary mb-3">Guru & Staff Sekolah</h2>
      <p class="text-muted">Tim pendidik profesional yang berpengalaman</p>
    </div>
    <div class="row g-4 justify-content-center">
      <!-- Card Guru 1 -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="position-relative mb-3">
              <img src="assets/img/member.png" class="rounded-circle shadow-sm" width="80" height="80" alt="Member" style="object-fit: cover;" />
            </div>
            <h5 class="card-title mb-1 fw-bold">Nama Guru</h5>
            <p class="card-text text-muted small mb-0">Wali Kelas X RPL</p>
          </div>
        </div>
      </div>
      <!-- Card Guru 2 -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="position-relative mb-3">
              <img src="assets/img/member.png" class="rounded-circle shadow-sm" width="80" height="80" alt="Member" style="object-fit: cover;" />
            </div>
            <h5 class="card-title mb-1 fw-bold">Nama Guru</h5>
            <p class="card-text text-muted small mb-0">Guru TKJ</p>
          </div>
        </div>
      </div>
      <!-- Card Guru 3 -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="position-relative mb-3">
              <img src="assets/img/member.png" class="rounded-circle shadow-sm" width="80" height="80" alt="Member" style="object-fit: cover;" />
            </div>
            <h5 class="card-title mb-1 fw-bold">Nama Guru</h5>
            <p class="card-text text-muted small mb-0">Guru Multimedia</p>
          </div>
        </div>
      </div>
      <!-- Card Guru 4 -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="position-relative mb-3">
              <img src="assets/img/member.png" class="rounded-circle shadow-sm" width="80" height="80" alt="Member" style="object-fit: cover;" />
            </div>
            <h5 class="card-title mb-1 fw-bold">Staff Admin</h5>
            <p class="card-text text-muted small mb-0">Tata Usaha</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Informasi Lainnya Section -->
<section class="section bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-6 fw-bold text-primary mb-3">Informasi Lainnya</h2>
      <p class="text-muted">Fasilitas dan keunggulan sekolah kami</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4 text-center">
            <div class="mb-3">
              <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
            </div>
            <h4 class="card-title fw-bold text-primary mb-3">Ekstrakurikuler</h4>
            <p class="card-text text-muted lh-lg">
              Beragam kegiatan ekstra: Pramuka, OSIS, English Club, dan lainnya untuk mengembangkan bakat siswa.
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4 text-center">
            <div class="mb-3">
              <i class="bi bi-trophy-fill text-warning" style="font-size: 3rem;"></i>
            </div>
            <h4 class="card-title fw-bold text-primary mb-3">Prestasi</h4>
            <p class="card-text text-muted lh-lg">
              Sekolah kami telah meraih prestasi tingkat nasional di bidang teknologi dan seni.
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4 text-center">
            <div class="mb-3">
              <i class="bi bi-building-fill text-success" style="font-size: 3rem;"></i>
            </div>
            <h4 class="card-title fw-bold text-primary mb-3">Kemitraan Industri</h4>
            <p class="card-text text-muted lh-lg">
              Bekerjasama dengan perusahaan besar seperti Telkom, Google, dan lainnya.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
  <div class="container">
    <p class="mb-0">© 2025 SMKN 64 Jakarta. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>