<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 1) {
    header("location:login.php?pesan=belum_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Artikel - Admin First Living</title>
  <link rel="stylesheet" href="desain.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
    body { background:#fff; margin:0; padding:0; font-family: Arial, sans-serif; display:flex; flex-direction:column; min-height:100vh; }
    header h1 { font-size:2rem; font-weight:700; color:#6B4E38; }
    .menu-btn { font-size:1.6rem; color:#6B4E38; background:none; border:none; }
    footer p { margin:0; }
    main { flex:1; display:flex; flex-direction:column; justify-content:center; }
    h2 { font-size:1.75rem; font-weight:600; color:#333; margin-bottom:1.5rem; }
    label { font-weight:500; color:#444; }
    .form-text { font-size:0.85rem; color:#666; }
    .btn { display:flex; align-items:center; justify-content:center; }
    .btn + .btn { margin-left:10px; }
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
    <div class="dropdown mb-3">
      <button class="btn btn-light dropdown-toggle w-100 text-start fw-bold text-uppercase" type="button" id="dropdownArtikel" data-bs-toggle="dropdown" aria-expanded="false">
        Artikel Terbaru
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
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h2 class="text-center mb-4">Tambah Artikel Baru</h2>
      <form action="artikel_proses_tambah.php" method="POST" enctype="multipart/form-data" class="p-4 border rounded-3 shadow-sm bg-light">
        <div class="mb-3">
          <label for="judul" class="form-label">Judul Artikel</label>
          <input type="text" class="form-control" id="judul" name="judul" required>
        </div>
        <div class="mb-3">
          <label for="konten" class="form-label">Isi Artikel</label>
          <textarea class="form-control" id="konten" name="konten" rows="10" required></textarea>
        </div>
        <div class="mb-3">
          <label for="gambar" class="form-label">Unggah Gambar</label>
          <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
          <div class="form-text">Format yang diperbolehkan: JPG, JPEG, PNG, GIF.</div>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" name="tambah_artikel" class="btn text-white me-2 px-4" style="background-color: #6B4E38;">Simpan Artikel</button>
          <a href="artikel.php" class="btn btn-secondary px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</main>

<footer class="w-100 py-4 text-white mt-auto" style="background:#6B4E38;">
  <div class="container d-flex justify-content-between small">
    <p class="text-light">© <?php echo date("Y"); ?> First Living. Hak cipta dilindungi.</p>
    <p class="text-light">Design by Aqsha</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>