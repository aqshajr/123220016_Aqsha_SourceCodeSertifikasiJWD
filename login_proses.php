<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query_login = mysqli_query($konek, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek_login = mysqli_num_rows($query_login);

    if ($cek_login > 0) {
        $data_user = mysqli_fetch_assoc($query_login);

        $_SESSION['username'] = $username;
        $_SESSION['nama_lengkap'] = $data_user['nama_lengkap'];
        $_SESSION['role'] = $data_user['role'];
        $_SESSION['status'] = "login";

        if ($data_user['role'] == 1) {
            header("location:index.php"); 
        } else {
            header("location:index.php");
        }
    } else {
        header("location:login.php?pesan=gagal");
    }
}
?>