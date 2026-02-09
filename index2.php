<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Landing Page Sederhana</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      scroll-behavior: smooth;
    }
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      background: linear-gradient(135deg, #0d6efd, #6ea8fe);
      color: white;
    }
    .feature-icon {
      font-size: 40px;
    }
    footer {
      background: #f8f9fa;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">ASIS</a>

      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="btn btn-light text-primary ms-2" href="#kontak">Masuk</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="hero text-center text-lg-start">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12">
          <h1 class="display-4 fw-bold">Sistem Aspirasi Siswa</h1>
          <p class="lead mt-3">
            Aplikasi sederhana untuk menampung kritik, saran, dan aspirasi siswa secara cepat dan efisien.
          </p>
          <a href="#kontak" class="btn btn-light btn-lg mt-3">Mulai Sekarang</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Fitur -->
  <section id="fitur" class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-5">Fitur Utama</h2>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <div class="feature-icon mb-3">📝</div>
              <h5>Kirim Aspirasi</h5>
              <p>Siswa dapat mengirim kritik dan saran dengan mudah.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <div class="feature-icon mb-3">🔒</div>
              <h5>Anonim</h5>
              <p>Privasi siswa terjaga dengan fitur anonymous.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <div class="feature-icon mb-3">📊</div>
              <h5>Dashboard</h5>
              <p>Admin dapat melihat data dan laporan secara real-time.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang -->
  <section id="tentang" class="py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold mb-3">Tentang Aplikasi</h2>
      <p class="mx-auto" style="max-width: 700px;">
        ASIS dibuat untuk membantu sekolah menampung suara siswa secara digital sehingga komunikasi antara siswa dan sekolah menjadi lebih efektif.
      </p>
    </div>
  </section>

  <!-- Kontak -->
  <section id="kontak" class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">Siap Menggunakan?</h2>
      <a href="#" class="btn btn-primary btn-lg">Login Sekarang</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-3 text-center">
    <small>© 2026 ASIS - Aspirasi Siswa</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
