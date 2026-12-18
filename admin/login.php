<?php
session_start();

include '../koneksaun.php';

$username = $_POST['txtusername'];
$password = $_POST['txtpassword'];

$login = mysqli_query($konek, "SELECT * FROM user where username='$username' and password='$password'");
$cek = mysqli_num_rows($login);

if ($cek > 0) {

    $data = mysqli_fetch_assoc($login);

    if ($data['nivel'] == "admin") {
        $_SESSION['id'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $data['email'];
        $_SESSION['nivel'] = "admin";
        header("location: master.php");

    } else if ($data['nivel'] == "normal") {
        $_SESSION['id'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $data['email'];
        $_SESSION['nivel'] = "normal";
        header("location: ../user/home.php");
    } else {

        header("location:index.php?mensajen=lalos");
    }
} else {
    header("location:index.php?mensajen=falla");
}