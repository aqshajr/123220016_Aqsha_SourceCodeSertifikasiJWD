<?php
session_start();
include "koneksi.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hunian Kami - First Living</title>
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
  <h2>Hunian Kami</h2>
  <p>First Living menawarkan beragam pilihan hunian yang sesuai dengan kebutuhan Anda:</p>

  <div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="assets/hunian1.jpg" class="card-img-top" alt="Kost Putri 124" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h6 class="card-title fw-bold">Kost Putri 124</h6>
                <p class="card-text small text-muted"><strong>Tipe:</strong> Kost-kostan<br><strong>Harga:</strong> Rp 1.500.000/bulan<br><strong>Kuota Kamar:</strong> 20</p>
                <p class="card-text small">
                  <strong>Fasilitas:</strong>
                  <ul>
                    <li>AC</li>
                    <li>Kamar Mandi Dalam</li>
                    <li>Furnished</li>
                    <li>WiFi</li>
                  </ul>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="assets/hunian2.jpg" class="card-img-top" alt="Perum 124" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h6 class="card-title fw-bold">Perum 124</h6>
                <p class="card-text small text-muted"><strong>Tipe:</strong> Kontrakan<br><strong>Harga:</strong> Rp 2.500.000/bulan<br><strong>Kuota Kontrakan:</strong> 3</p>
                <p class="card-text small">
                  <strong>Fasilitas:</strong>
                  <ul>
                    <li>2 Kamar Tidur</li>
                    <li>Dapur</li>
                    <li>Ruang Tamu</li>
                    <li>Parkir Luas</li>
                  </ul>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="assets/hunian3.jpg" class="card-img-top" alt="Kost 99" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h6 class="card-title fw-bold">Kost 99</h6>
                <p class="card-text small text-muted"><strong>Tipe:</strong> Kost-kostan<br><strong>Harga:</strong> Rp 1.200.000/bulan<br><strong>Kuota Kamar:</strong> 15</p>
                <p class="card-text small">
                  <strong>Fasilitas:</strong>
                  <ul>
                    <li>Kamar Mandi Dalam</li>
                    <li>Dapur Bersama</li>
                    <li>Area Jemur</li>
                    <li>Keamanan 24 Jam</li>
                  </ul>
                </p>
            </div>
        </div>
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
</body>
</html>