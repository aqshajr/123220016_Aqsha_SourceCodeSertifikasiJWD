<?php
header("Content-Type: text/html; charset=utf-8");
session_start();
include 'koneksi.php';

if (isset($_POST['tambah_artikel'])) {
    $judul = mysqli_real_escape_string($konek, $_POST['judul']);
    $konten = mysqli_real_escape_string($konek, $_POST['konten']);

    $gambar = NULL;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/";
        $file_name = basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        if ($_FILES['gambar']['size'] > 2000000) { 
            header("location:artikel.php?pesan=ukuran_gambar_terlalu_besar");
            exit();
        }

        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            header("location:artikel.php?pesan=ekstensi_tidak_diizinkan");
            exit();
        }

        $gambar = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));
    }

    $query_insert_artikel = "INSERT INTO artikel (judul, konten, tanggal_publikasi, gambar) VALUES ('$judul', '$konten', CURDATE(), '$gambar')";

    if (mysqli_query($konek, $query_insert_artikel)) {
        header("location:artikel.php?pesan=tambah_berhasil");
        exit(); 
    } else {
        header("location:artikel.php?pesan=tambah_gagal");
        exit(); 
    }
}
?>