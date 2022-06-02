<?php
    include '../koneksaun.php';

    $id = $_GET['kategori'];

    mysqli_query($konek, "delete from tbl_file where kategori='$id'");

    header("location: project_tampil.php");

?>