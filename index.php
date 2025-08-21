<?php    
session_start();
include "koneksi.php";

$query_latest_articles = mysqli_query($konek, "SELECT id_artikel, judul, konten, gambar FROM artikel ORDER BY tanggal_publikasi DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>First Living, Hunian Pilihan Anda</title>
  <link rel="stylesheet" href="desain.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    body { background:#fff; margin:0; padding:0; font-family: Arial, sans-serif; }
    header h1 { font-size:2rem; font-weight:700; color:#6B4E38; }
    .menu-btn { font-size:1.6rem; color:#6B4E38; background:none; border:none; }
    .card { display:flex; flex-direction:column; border-radius:10px; overflow:hidden; }
    .card-body { flex:1; display:flex; flex-direction:column; }
    .card-body p { flex-grow:1; font-size:0.95rem; line-height:1.5; }
    .card-body a.btn { 
      margin-top:auto; 
      font-size:0.9rem; 
      display:flex; 
      align-items:center; 
      justify-content:center; 
      text-align:center; 
      border-radius:6px; 
      height:36px; 
    }
    footer p { margin:0; }
    h2 { font-size:1.75rem; font-weight:600; color:#333; }
    h3 { font-size:1.3rem; font-weight:600; color:#6B4E38; }
    p { font-size:1rem; color:#444; }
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
        <li class="nav-item"><a class="nav-link active" href="tentang_kami.php">About Us</a></li>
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
            echo '<li><a class="dropdown-item" href="artikel_detail.php?id='.$data_sidebar_artikel['id_artikel'].'">'.htmlspecialchars($data_sidebar_artikel['judul']).'</a></li>';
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
  <h2 class="mb-3">Selamat Datang di First Living</h2>
  <p>
    First Living hadir sebagai solusi hunian modern yang sederhana namun tetap nyaman, 
    kami membantu Anda menemukan tempat tinggal yang sesuai dengan gaya hidup, mulai dari kost hingga kontrakan. 
    Dengan suasana yang tenang, lokasi yang strategis, serta fasilitas yang mendukung, 
    kami berkomitmen memberikan pengalaman tinggal yang membuat aktivitas sehari-hari lebih mudah, aman, dan menyenangkan.
  </p>

  <h3 class="mt-5 mb-3">Artikel Terbaru</h3>
  <div class="row g-4">
    <?php if (mysqli_num_rows($query_latest_articles) > 0) { ?>
      <?php while ($data_article = mysqli_fetch_array($query_latest_articles)) { ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <?php if (!empty($data_article['gambar'])) { ?>
              <img src="display_image.php?id=<?php echo $data_article['id_artikel']; ?>&type=artikel" 
                   class="card-img-top" alt="<?php echo htmlspecialchars($data_article['judul']); ?>" 
                   style="height:160px;object-fit:cover;">
            <?php } else { ?>
              <img src="https://via.placeholder.com/300x160?text=No+Image" class="card-img-top" alt="No Image">
            <?php } ?>
            <div class="card-body">
              <h6 class="card-title fw-bold"><?php echo htmlspecialchars($data_article['judul']); ?></h6>
              <p class="card-text small text-muted"><?php echo substr(htmlspecialchars($data_article['konten']), 0, 100); ?>...</p>
              <a href="artikel_detail.php?id=<?php echo $data_article['id_artikel']; ?>" 
                 class="btn btn-sm text-white" 
                 style="background:#6B4E38;">Baca</a>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <p class="text-center">Belum ada artikel terbaru.</p>
    <?php } ?>
  </div>
</main>

<footer class="w-100 py-4 text-white" style="background:#6B4E38;">
  <div class="container d-flex justify-content-between small">
    <p class="text-light">© <?php echo date("Y"); ?> First Living. All rights reserved.</p>
    <p class="text-light">Design by Aqsha</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
