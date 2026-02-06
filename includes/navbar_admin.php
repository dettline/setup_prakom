<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="<?= base_url."bootstrap/css/bootstrap.min.css"; ?>">
  <link rel="stylesheet" href="<?= base_url."bootstrap-icons/bootstrap-icons.css"; ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<!-- Awal Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a href="<?= base_url."admin"; ?>" class="navbar-brand">Aspirasi Siswa</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="<?= base_url."admin/kelas"; ?>">Kelas</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Siswa</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Aspirasi</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Feedback</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="btn btn-danger" href="#contact">Keluar</a></li>
        </ul>
      </div>
    </div>
  </nav>
<!-- Akhir Navbar -->