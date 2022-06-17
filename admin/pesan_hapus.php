<?php include '../koneksaun.php';
if (isset($_GET['id'])) {
	$qry = mysqli_query($konek, "delete from tbl_pesan where kode='" . $_GET["id"] . "'");
	$data  = mysqli_fetch_array($qry);
	header('location: fosai_mensagem_read.php');
}
