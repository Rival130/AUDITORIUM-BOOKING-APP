<?php include 'header.php';
?>

<div class="container-fluid px-0" style="max-width: 1200px;">
	<div class="card border-0 shadow-sm rounded-4">
		<div class="card-body p-3 p-md-4">
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
				<h1 class="h4 fw-bold mb-0">LISTA EVENTU</h1>
			</div>

			<div class="table-responsive border rounded-3 mb-4">
				<table class="table table-striped table-hover align-middle mb-0 admin-table">
					<thead>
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
							<th>ASAUN</th>
						</tr>
					</thead>
					<tbody>
					<?php
					// Include / load file koneksaun.php
					$page = (isset($_GET['page'])) ? (int)$_GET['page'] : 1;
					if ($page < 1) { $page = 1; }

					$limit = 5; // Jumlah data per halamannya

					// Untuk menentukan dari data ke berapa yang akan ditampilkan pada tabel yang ada di database
					$limit_start = ($page - 1) * $limit;

					// Buat query untuk menampilkan data siswa sesuai limit yang ditentukan
					$sql = mysqli_query($konek, "SELECT * FROM book LIMIT " . $limit_start . "," . $limit);

					$no = $limit_start + 1; // Untuk penomoran tabel
					$hasRows = false;
					while ($data = mysqli_fetch_array($sql)) { // Ambil semua data dari hasil eksekusi $sql
						$hasRows = true;
						$status = $data['status'];
						if ($status === 'accept') {
							$badgeClass = 'text-bg-success';
							$statusLabel = 'Confirmed';
						} elseif ($status === 'not_accept') {
							$badgeClass = 'text-bg-warning';
							$statusLabel = 'Unconfirmed';
						} else {
							$badgeClass = 'text-bg-secondary';
							$statusLabel = 'Unknown';
						}
					?>
						<tr>
							<td><?php echo $no; ?></td>
							<td class="fw-semibold"><?php echo htmlspecialchars($data['title']); ?></td>
							<td><?php echo htmlspecialchars($data['responsavel']); ?></td>
							<td class="text-nowrap"><?php echo htmlspecialchars($data['phone_nu']); ?></td>
							<td class="text-nowrap"><?php echo htmlspecialchars($data['date']); ?></td>
							<td class="text-nowrap"><?php echo htmlspecialchars($data['start']); ?></td>
							<td class="text-nowrap"><?php echo htmlspecialchars($data['end']); ?></td>
							<td><?php echo htmlspecialchars($data['desk']); ?></td>
							<td><span class="badge rounded-pill <?php echo $badgeClass; ?>"><?php echo $statusLabel; ?></span></td>
							<td>
								<div class="d-flex gap-1">
									<a class="btn btn-sm btn-outline-primary fw-semibold" href="avizu_edit.php?id=<?php echo base64_encode($data['id_event']); ?>">EDIT</a>
									<a class="btn btn-sm btn-outline-danger fw-semibold" href="avizu_apga.php?id=<?php echo $data['id_event']; ?>">DELETE</a>
								</div>
							</td>
						</tr>
					<?php
						$no++; // Tambah 1 setiap kali looping
					}
					if (!$hasRows) {
					?>
						<tr>
							<td colspan="10" class="text-center text-body-secondary py-4">No events found.</td>
						</tr>
					<?php
					}
					?>
					</tbody>
				</table>
			</div>

			<nav aria-label="Events pagination">
				<ul class="pagination justify-content-center flex-wrap mb-0">
					<!-- LINK FIRST AND PREV -->
					<?php
					if ($page == 1) {
					?>
						<li class="page-item disabled"><a class="page-link" href="#">ANTES</a></li>
						<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>
					<?php
					} else {
						$link_prev = ($page > 1) ? $page - 1 : 1;
					?>
						<li class="page-item"><a class="page-link" href="avizu_fosai.php?page=1">ANTES</a></li>
						<li class="page-item"><a class="page-link" href="avizu_fosai.php?page=<?php echo $link_prev; ?>">&laquo;</a></li>
					<?php
					}
					?>
					<!-- LINK NUMBER -->
					<?php
					$sql2 = mysqli_query($konek, "SELECT COUNT(*) AS TOTAL FROM book");
					$get_jumlah = mysqli_fetch_array($sql2);

					$jumlah_page = max(1, ceil($get_jumlah['TOTAL'] / $limit));
					$jumlah_number = 3;
					$start_number = ($page > $jumlah_number) ? $page - $jumlah_number : 1;
					$end_number = ($page < ($jumlah_page - $jumlah_number)) ? $page + $jumlah_number : $jumlah_page;

					for ($i = $start_number; $i <= $end_number; $i++) {
						$link_active = ($page == $i) ? ' active' : '';
					?>
						<li class="page-item<?php echo $link_active; ?>"><a class="page-link" href="avizu_fosai.php?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
					<?php
					}
					?>
					<!-- LINK NEXT AND LAST -->
					<?php
					if ($page >= $jumlah_page) {
					?>
						<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>
						<li class="page-item disabled"><a class="page-link" href="#">DEPOIS</a></li>
					<?php
					} else {
						$link_next = ($page < $jumlah_page) ? $page + 1 : $jumlah_page;
					?>
						<li class="page-item"><a class="page-link" href="avizu_fosai.php?page=<?php echo $link_next; ?>">&raquo;</a></li>
						<li class="page-item"><a class="page-link" href="avizu_fosai.php?page=<?php echo $jumlah_page; ?>">DEPOIS</a></li>
					<?php
					}
					?>
				</ul>
			</nav>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>
