<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kontak - SMKN 64 Jakarta</title>

  <!-- Bootstrap & Poppins -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  
  <style>
    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .contact-info-item {
      padding: 15px 0;
      border-bottom: 1px solid #eee;
      transition: all 0.3s ease;
    }
    
    .contact-info-item:last-child {
      border-bottom: none;
    }
    
    .contact-info-item:hover {
      background-color: #f8f9fa;
      padding-left: 10px;
      border-radius: 8px;
    }
    
    .contact-info-item i {
      width: 24px;
      color: #007bff;
    }
    
    .map-container {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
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

<!-- Kontak -->
<section class="section bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h1 class="display-6 fw-bold text-primary mb-3">Hubungi Kami</h1>
      <p class="lead text-muted mx-auto" style="max-width: 600px;">
        Silakan kirimkan pesan atau hubungi kami melalui informasi berikut.
      </p>
    </div>

    <div class="card border-0 shadow-sm mb-5" style="border-radius: 15px;">
      <div class="card-body p-5">
        <div class="row g-5">
          <!-- Form -->
          <div class="col-md-6">
            <h4 class="fw-bold text-primary mb-4">
              <i class="bi bi-envelope-fill me-2"></i>Kirim Pesan
            </h4>
            <form>
              <div class="mb-4">
                <label for="nama" class="form-label fw-semibold">Nama</label>
                <input type="text" id="nama" class="form-control form-control-lg" placeholder="Masukkan nama lengkap" required />
              </div>
              <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" class="form-control form-control-lg" placeholder="nama@email.com" required />
              </div>
              <div class="mb-4">
                <label for="pesan" class="form-label fw-semibold">Pesan</label>
                <textarea id="pesan" rows="5" class="form-control" placeholder="Tulis pesan Anda di sini..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-send-fill me-2"></i>Kirim
              </button>
            </form>
          </div>

          <!-- Info Kontak -->
          <div class="col-md-6">
            <h4 class="fw-bold text-primary mb-4">
              <i class="bi bi-info-circle-fill me-2"></i>Informasi Kontak
            </h4>
            
            <div class="contact-info-item">
              <div class="d-flex align-items-start">
                <i class="bi bi-geo-alt-fill me-3 mt-1"></i>
                <div>
                  <h6 class="fw-bold mb-1">Alamat</h6>
                  <p class="text-muted mb-0">Jl. Mpok Nori, RT.9/RW.3, Bambu Apus, Kec. Cipayung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13890</p>
                </div>
              </div>
            </div>
            
            <div class="contact-info-item">
              <div class="d-flex align-items-start">
                <i class="bi bi-envelope-fill me-3 mt-1"></i>
                <div>
                  <h6 class="fw-bold mb-1">Email</h6>
                  <p class="text-muted mb-0">info@smkn64jakarta.sch.id</p>
                </div>
              </div>
            </div>
            
            <div class="contact-info-item">
              <div class="d-flex align-items-start">
                <i class="bi bi-telephone-fill me-3 mt-1"></i>
                <div>
                  <h6 class="fw-bold mb-1">Telepon</h6>
                  <p class="text-muted mb-0">08978891895</p>
                </div>
              </div>
            </div>
            
            <div class="contact-info-item">
              <div class="d-flex align-items-start">
                <i class="bi bi-clock-fill me-3 mt-1"></i>
                <div>
                  <h6 class="fw-bold mb-1">Jam Operasional</h6>
                  <p class="text-muted mb-0">Senin - Jumat, 07.00 - 15.00 WIB</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Google Maps -->
    <div class="text-center mb-4">
      <h4 class="fw-bold text-primary mb-2">Lokasi Sekolah</h4>
      <p class="text-muted">Temukan kami di peta berikut</p>
    </div>
    
    <div class="map-container">
      <div class="ratio ratio-16x9">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.258969000209!2d106.84517299999999!3d-7.2094551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e683a8e1c14fcdb%3A0x4bc8f9b3b1811849!2sSMK%20Negeri%2064%20Jakarta!5e0!3m2!1sid!2sid!4v1690000000000!5m2!1sid!2sid"
          width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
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