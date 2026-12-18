<?php include '../koneksaun.php';
if (isset($_GET['id'])) {
	$qry = mysqli_query($konek, "delete from book where id_event='" . $_GET['id'] . "'");

	$lokasi = $data['figura'];
	$hapus_gambar = "../img/blog/$lokasi";
	unlink($hapus_gambar);
	header('location: avizu_fosai.php');
}
