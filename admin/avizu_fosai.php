<?php include 'header.php';
?>

<head>
	<style>
		table {
			border-collapse: collapse;
			width: 100%;
		}
		th,
		td {
			text-align: left;
			padding: 8px;
		}

		tr:nth-child(even) {
			background-color: #f2f2f2
		}

		th {
			background-color: #262e69;
			color: white;
		}

		.pagination {
			display: inline-block;
		}

		.pagination li {
			color: black;
			float: left;
			padding: 8px 16px;
			text-decoration: none;
			transition: background-color .3s;
			border: 1px solid #ddd;
		    margin: 0 .2rem;
		}

		.pagination li.active {
			background-color: #262e69;
			color: white;
			border: 0px solid #262e69;
		}

		.pagination li:hover:not(.active) {
			background-color: #ddd;
		}
	</style>
</head>

<section class="statistics">
	<div class="card-body">
		<h3>LISTA EVENTU</h3>
		<div class="table-responsive">
			<table class="table">
				<tr>
					<th>NO</th>
					<th>TITLE</th>
					<th>ORGANIZER</th>
					<th>PHONE NUMBER</th>
					<th>DATE</th>
					<th>START</th>
					<th>END</th>
					<th>DESCRIPTION</th>
					<th>STATUS</th>
					<th colspan="2">ASAUN</th>
				</tr>

				<?php
				// Include / load file koneksaun.php
				$page = (isset($_GET['page'])) ? $_GET['page'] : 1;

				$limit = 5; // Jumlah data per halamannya

				// Untuk menentukan dari data ke berapa yang akan ditampilkan pada tabel yang ada di database
				$limit_start = ($page - 1) * $limit;

				// Buat query untuk menampilkan data siswa sesuai limit yang ditentukan
				$sql = mysqli_query($konek, "SELECT * FROM book LIMIT " . $limit_start . "," . $limit);

				$no = $limit_start + 1; // Untuk penomoran tabel
				while ($data = mysqli_fetch_array($sql)) { // Ambil semua data dari hasil eksekusi $sql
				?>
					<tr>
						<td> <?php echo $no; ?></td>
						<td> <?php echo $data['title']; ?></td>
						<td> <?php echo $data['responsavel']; ?></td>
						<td> <?php echo $data['phone_nu']; ?></td>
						<td> <?php echo $data['date']; ?></td>
						<td> <?php echo $data['start']; ?></td>
						<td> <?php echo $data['end']; ?></td>
						<td> <?php echo $data['desk']; ?></td>
						<td><?php
    $status = $data['status'];
    if ($status === 'accept') {
        echo 'Confirmed';
    } elseif ($status === 'not_accept') {
        echo 'Unconfirmed';
    } else {
        echo 'Unknown'; // Handle other possible values if needed
    }
?></td>
						<td> <a href="avizu_edit.php?id=<?php echo base64_encode($data['id_event']); ?>">EDIT</a></td>
						<td> <a href="avizu_apga.php?id=<?php echo $data['id_event']; ?> ">DELETE</a></td>
					</tr>
				<?php
					$no++; // Tambah 1 setiap kali looping
				}
				?>
			</table>
		</div>
	</div>

	<ul class="pagination">
		<!-- LINK FIRST AND PREV -->
		<?php
		if ($page == 1) { // Jika page adalah page ke 1, maka disable link PREV
		?>
			<li class="disabled"><a href="#">ANTES</a></li>
			<li class="disabled"><a href="#">&laquo;</a></li>
		<?php
		} else { // Jika page bukan page ke 1
			$link_prev = ($page > 1) ? $page - 1 : 1;
		?>
			<li><a href="avizu_fosai.php?page=1">DEPOIS</a></li>
			<li><a href="avizu_fosai.php?page=<?php echo $link_prev; ?>">&laquo;</a></li>
		<?php
		}
		?>
		<!-- LINK NUMBER -->

		<?php
		// Buat query untuk menghitung semua jumlah data
		$sql2 = mysqli_query($konek, "SELECT COUNT(*) AS TOTAL FROM book");
		$get_jumlah = mysqli_fetch_array($sql2);

		$jumlah_page = ceil($get_jumlah['TOTAL'] / $limit); // Hitung jumlah halamannya
		$jumlah_number = 3; // Tentukan jumlah link number sebelum dan sesudah page yang aktif
		$start_number = ($page > $jumlah_number) ? $page - $jumlah_number : 1; // Untuk awal link number
		$end_number = ($page < ($jumlah_page - $jumlah_number)) ? $page + $jumlah_number : $jumlah_page; // Untuk akhir link number

		for ($i = $start_number; $i <= $end_number; $i++) {
			$link_active = ($page == $i) ? ' class="active"' : '';
		?>
			<li<?php echo $link_active; ?>><a href="avizu_fosai.php?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
			<?php
		}
			?>
			<!-- LINK NEXT AND LAST -->
			<?php
			// Jika page sama dengan jumlah page, maka disable link NEXT nya
			// Artinya page tersebut adalah page terakhir 
			if ($page == $jumlah_page) { // Jika page terakhir
			?>
				<li class="disabled"><a href="#">&raquo;</a></li>
				<li class="disabled"><a href="#">DEPOIS</a></li>
			<?php
			} else { // Jika Bukan page terakhir
				$link_next = ($page < $jumlah_page) ? $page + 1 : $jumlah_page;
			?>
				<li><a href="avizu_fosai.php?page=<?php echo $link_next; ?>">&raquo;</a></li>
				<li><a href="avizu_fosai.php?page=<?php echo $jumlah_page; ?>">DEPOIS</a></li>
			<?php
			}
			?>
	</ul>
</section>

<?php include 'footer.php'; ?>