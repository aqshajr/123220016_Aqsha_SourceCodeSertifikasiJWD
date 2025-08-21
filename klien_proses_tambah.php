<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php?pesan=belum_login");
    exit();
}

if (isset($_SESSION['role']) && $_SESSION['role'] == 1) {
    header("location:admin_dashboard.php?pesan=tidak_ada_akses");
    exit();
}

if (isset($_POST['tambah_klien'])) {
    $nama_klien = $_SESSION['nama_lengkap']; 
    $review = $_POST['review'];

    $query_insert_klien = "INSERT INTO klien (nama_klien, review) VALUES ('$nama_klien', '$review')";

    if (mysqli_query($konek, $query_insert_klien)) {
        header("location:review_klien.php?pesan=tambah_berhasil");
    } else {
        header("location:review_klien.php?pesan=tambah_gagal");
    }
}
?>