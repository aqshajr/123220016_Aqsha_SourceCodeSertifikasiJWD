<?php
include "koneksi.php";

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];

    if ($type == 'artikel') {
        $sql = "SELECT gambar FROM artikel WHERE id_artikel = '$id'";
    } else if ($type == 'gallery') {
        $sql = "SELECT gambar FROM gallery WHERE id_event = '$id'";
    } else if ($type == 'hunian') {
        $sql = "SELECT gambar FROM hunian WHERE id_hunian = '$id'";
    } else {
        die("Tipe tidak valid.");
    }

    $result = mysqli_query($konek, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $imageData = $row['gambar'];

        header("Content-Type: image/jpeg"); 
        echo $imageData;
    } else {
        header("Content-Type: image/png");
        readfile("placeholder.png");
    }
} else {
    die("ID atau tipe tidak ditemukan.");
}
?>