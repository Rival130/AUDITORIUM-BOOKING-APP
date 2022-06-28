<?php
include '../koneksaun.php';

if (isset($_GET['id'])) {
    $qry = mysqli_query($konek, "delete from tbla_padre where id_padre='" . $_GET['id'] . "'");


    $lokasi = $data['data_file'];
    $hapus_gambar = "project/$lokasi";
    unlink($hapus_gambar);
    header('location: padre_fosai.php');
}
