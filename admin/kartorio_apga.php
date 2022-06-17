<?php
include '../koneksaun.php';

if (isset($_GET['id'])) {
    $qry = mysqli_query($konek, "delete from tbla_kartorio where id_kartorio='" . $_GET['id'] . "'");


    $lokasi = $data['data_file'];
    $hapus_gambar = "project/$lokasi";
    unlink($hapus_gambar);
    header('location: kartorio_fosai.php');
}
