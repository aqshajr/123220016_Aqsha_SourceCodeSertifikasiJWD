<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password != $konfirmasi_password) {
        header("location:register.php?pesan=password_tidak_sama");
        exit();
    }

    $query_cek_username = mysqli_query($konek, "SELECT * FROM user WHERE username = '$username'");
    if (mysqli_num_rows($query_cek_username) > 0) {
        header("location:register.php?pesan=username_sudah_ada");
        exit();
    }


    $query_insert_user = mysqli_query($konek, "INSERT INTO user (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama_lengkap', 0)");

    if ($query_insert_user) {
        header("location:login.php?pesan=registrasi_berhasil");
    } else {
        header("location:register.php?pesan=registrasi_gagal");
    }
}
?>