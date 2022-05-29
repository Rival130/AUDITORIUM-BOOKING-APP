<?php
// koneksi database
include '../koneksaun.php';

// menangkap data id yang di kirim dari url
$id = $_GET['id'];


// menghapus data dari database
mysqli_query($konek, "delete from tbl_file where id='$id'");

// mengalihkan halaman kembali ke index.php
header("location: project_tampil.php");
