<?php 
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak Kami - First Living</title>
  <link rel="stylesheet" href="desain.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
      font-family: Arial, sans-serif;
      background:#fff;
    }
    main {
      flex: 1;
    }

    header h1 { font-size:2rem; font-weight:700; color:#6B4E38; }
    .menu-btn { font-size:1.6rem; color:#6B4E38; background:none; border:none; }
    footer p { margin:0; }
    h2 { font-size:1.9rem; font-weight:600; color:#333; }
    p, address { font-size:1rem; color:#444; line-height:1.6; margin-bottom:0; }

    .contact-card {
      border-radius:12px; 
      background:#F5EFE6; 
      padding:25px; 
      box-shadow:0 3px 10px rgba(0,0,0,0.08);
      height:100%;
    }
    .contact-info strong { color:#6B4E38; }

    .icon-box {
      width:42px; height:42px; 
      display:flex; align-items:center; justify-content:center; 
      border-radius:50%; background:#6B4E38; 
      color:#fff; margin-right:15px; flex-shrink:0;
      font-size:18px;
    }
    .contact-row {
      display:flex; 
      align-items:center; 
      margin-bottom:18px;
    }
    .contact-row:last-child { margin-bottom:0; }

    .contact-map, .contact-card {
      min-height:350px;
    }
    .contact-map iframe {
      width:100%;
      height:100%;
      border:0;
      border-radius:12px;
    }
  </style>
</head>
<body>

<header class="w-100 py-3" style="background-color:#F5EFE6;">
  <div class="container d-flex justify-content-between align-items-center">
    <button class="menu-btn me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
      ☰
    </button>
    <div class="d-flex align-items-center flex-grow-1">
      <img src="assets/logo.png" alt="First Living Logo" style="max-width:60px;" class="me-2">
      <h1 class="m-0 flex-grow-1">First Living</h1>
    </div>
  </div>
</header>

<nav class="navbar navbar-expand-lg navbar-light py-2 w-100" style="background-color:#EAE3D2;">
  <div class="container">
    <div class="collapse navbar-collapse show">
      <ul class="navbar-nav w-100 d-flex justify-content-evenly">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="visi_misi.php">Visi & Misi</a></li>
        <li class="nav-item"><a class="nav-link" href="hunian_kami.php">Hunian Kami</a></li>
        <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang_kami.php">About Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" style="background-color:#EAE3D2;">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title fw-bold">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div class="dropdown mb-2">
      <button class="btn btn-light dropdown-toggle w-100 text-start fw-bold text-uppercase" type="button" id="dropdownArtikel" data-bs-toggle="dropdown" aria-expanded="false">
        Artikel
      </button>
      <ul class="dropdown-menu w-100" aria-labelledby="dropdownArtikel">
        <?php
        $query_sidebar_artikel = mysqli_query($konek, "SELECT id_artikel, judul FROM artikel ORDER BY tanggal_publikasi DESC LIMIT 5");
        if (mysqli_num_rows($query_sidebar_artikel) > 0) {
          while ($data_sidebar_artikel = mysqli_fetch_array($query_sidebar_artikel)) {
            echo '<li><a class="dropdown-item" href="artikel_detail.php?id='.htmlspecialchars($data_sidebar_artikel['id_artikel']).'">'.htmlspecialchars($data_sidebar_artikel['judul']).'</a></li>';
          }
        } else {
          echo '<li><span class="dropdown-item disabled">Belum ada artikel</span></li>';
        }
        ?>
      </ul>
    </div>

    <h6 class="text-uppercase fw-bold mt-4 mb-2">Event & Gallery</h6>
    <div class="list-group">
      <a href="event_galeri.php" class="list-group-item list-group-item-action">Event Galeri</a>
      <a href="review_klien.php" class="list-group-item list-group-item-action">Foto Klien Kami</a>
    </div>

    <h6 class="text-uppercase fw-bold mt-4 mb-2">Login</h6>
    <div class="list-group">
      <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login") { ?>
        <a href="logout.php" class="list-group-item list-group-item-action">Logout (<?php echo $_SESSION['username']; ?>)</a>
        <?php if ($_SESSION['role'] == 1) { ?>
          <a href="artikel_tambah.php" class="list-group-item list-group-item-action">Tambah Artikel</a>
        <?php } ?>
      <?php } else {
        ?>
        <a href="login.php" class="list-group-item list-group-item-action">Sign in</a>
        <a href="register.php" class="list-group-item list-group-item-action">Sign up</a>
      <?php } ?>
    </div>
  </div>
</div>

<main class="container my-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold">Kontak Kami</h2>
    <p class="text-muted">Silakan hubungi kami untuk kebutuhan informasi atau layanan First Living.</p>
  </div>

  <div class="row g-4 align-items-stretch">
    <div class="col-lg-6 d-flex">
      <div class="contact-card w-100">
        <div class="contact-row">
          <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
          <p class="contact-info"><strong>Alamat Kantor Pusat:</strong><br>
            Jl. Swasembada No. 42 RT. 12 RW. 04, Condongcatur<br>
            Kecamatan Depok, Kabupaten Sleman, DI Yogyakarta 44556<br>
            Indonesia
          </p>
        </div>

        <div class="contact-row">
          <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
          <p class="contact-info"><strong>Telepon:</strong> (062) 812345678</p>
        </div>

        <div class="contact-row">
          <div class="icon-box"><i class="bi bi-envelope-fill"></i></div>
          <p class="contact-info"><strong>Email:</strong> firstliving@gmail.com</p>
        </div>

        <div class="contact-row">
          <div class="icon-box"><i class="bi bi-clock-fill"></i></div>
          <p class="contact-info">Jam Operasional: Senin - Jumat, pukul 09.00 - 17.00 WIB</p>
        </div>
      </div>
    </div>
    <div class="col-lg-6 contact-map d-flex">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.438447088393!2d110.42422!3d-7.7546984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59805902e20d%3A0x79f187a206f20ff6!2sKost%20Paingan%20999!5e0!3m2!1sid!2sid!4v1724200000000!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</main>

<footer class="w-100 py-4 text-white" style="background:#6B4E38;">
  <div class="container d-flex justify-content-between small">
    <p class="text-light">© <?php echo date("Y"); ?> First Living. All rights reserved.</p>
    <p class="text-light">Design by Aqsha</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</body>
</html>
