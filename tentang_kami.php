<?php 
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - First Living</title>
  <link rel="stylesheet" href="desain.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    body { 
      background:#fff; 
      margin:0; 
      padding:0; 
      font-family: Arial, sans-serif; 
      display:flex;
      flex-direction:column;
      min-height:100vh;
    }
    header h1 { font-size:2rem; font-weight:700; color:#6B4E38; }
    .menu-btn { font-size:1.6rem; color:#6B4E38; background:none; border:none; }
    main { flex:1; }
    h2 { font-size:1.9rem; font-weight:600; color:#333; margin-bottom:1rem; }
    h3 { font-size:1.3rem; font-weight:600; color:#6B4E38; margin-top:2rem; }
    p { font-size:1rem; color:#444; line-height:1.7; margin-bottom:1rem; text-align:justify; }
    .highlight-card {
      background:#F9F6F1;
      border-left:6px solid #6B4E38;
      padding:1.2rem 1.5rem;
      border-radius:8px;
      margin-top:2rem;
    }
    footer p { margin:0; }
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
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link active fw-bold" href="tentang_kami.php">About Us</a></li>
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
      <?php } else { ?>
        <a href="login.php" class="list-group-item list-group-item-action">Sign in</a>
        <a href="register.php" class="list-group-item list-group-item-action">Sign up</a>
      <?php } ?>
    </div>
  </div>
</div>

<main class="container my-5">
  <h2 class="text-center mb-4">Tentang Kami</h2>
  <p>First Living berdiri sebagai usaha keluarga yang berkomitmen menghadirkan hunian nyaman dan layak bagi setiap individu maupun keluarga. Sejak awal berdirinya pada tahun 2000, kami meyakini bahwa rumah bukan sekadar tempat beristirahat, melainkan fondasi penting untuk kehidupan yang lebih baik.</p>

  <p>Seiring berjalannya waktu, First Living berkembang dari penyedia hunian sewa sederhana menjadi pengelola beragam jenis properti, mulai dari kost modern, perumahan nyaman, hingga kontrakan dengan sistem fleksibel. Dengan lokasi yang strategis dan lingkungan yang terawat, kami berupaya memberikan lebih dari sekadar tempat tinggal. Kami ingin menciptakan suasana hidup yang mendukung kenyamanan dan kebersamaan.</p>

  <p>Komitmen kami juga tercermin dari tim yang profesional dan berdedikasi. Kami memahami bahwa mencari hunian yang sesuai bisa menjadi tantangan, sehingga kami selalu siap mendampingi setiap langkah Anda, mulai dari memilih unit hingga layanan setelah penyewaan. Prinsip kami sederhana, yaitu memberikan pengalaman yang adil, transparan, dan menyenangkan bagi setiap penghuni.</p>

  <div class="highlight-card">
    <h3>Filosofi Kami</h3>
    <p>Kami percaya bahwa sebuah hunian memiliki peran penting dalam membentuk kehidupan yang lebih harmonis. Oleh karena itu, kami terus berupaya menjaga standar layanan, berinovasi dalam pengelolaan properti, dan tetap memegang nilai kekeluargaan sebagai dasar dari setiap langkah kami.</p>
  </div>
</main>

<footer class="w-100 py-4 text-white mt-auto" style="background:#6B4E38;">
  <div class="container d-flex justify-content-between small flex-wrap">
    <p class="text-light mb-0">© <?php echo date("Y"); ?> First Living. All rights reserved.</p>
    <p class="text-light mb-0">Design by Aqsha</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>