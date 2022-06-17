<?php
// koneksi database
include '../koneksaun.php';

// menangkap data id yang di kirim dari url
$id = $_GET['id'];


// menghapus data dari database
mysqli_query($konek, "delete from tbla_mensagem where id_mensagem='$id'");

// mengalihkan halaman kembali ke index.php
header("location: fosai_mensagem_lee.php");
