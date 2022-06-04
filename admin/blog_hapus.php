<?php include '../koneksaun.php';
if (isset($_GET['id'])) {
	$qry = mysqli_query($konek, "delete from tbla_avizU where id_avizu='" . $_GET['id'] . "'");

	$lokasi = $data['figura'];
	$hapus_gambar = "../img/blog/$lokasi";
	unlink($hapus_gambar);
	header('location: blog_tampil.php');
}
