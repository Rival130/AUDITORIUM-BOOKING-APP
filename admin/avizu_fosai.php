<?php include 'header.php';
?>

<section class="statistics">
	<div class="admin-card">
		<div class="card-header-row">
			<h3>LISTA EVENTU</h3>
		</div>

		<div class="table-responsive">
			<table class="table">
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
						$badgeClass = 'badge-confirmed';
						$statusLabel = 'Confirmed';
					} elseif ($status === 'not_accept') {
						$badgeClass = 'badge-unconfirmed';
						$statusLabel = 'Unconfirmed';
					} else {
						$badgeClass = 'badge-neutral';
						$statusLabel = 'Unknown';
					}
				?>
					<tr>
						<td><?php echo $no; ?></td>
						<td><strong><?php echo htmlspecialchars($data['title']); ?></strong></td>
						<td><?php echo htmlspecialchars($data['responsavel']); ?></td>
						<td><?php echo htmlspecialchars($data['phone_nu']); ?></td>
						<td><?php echo htmlspecialchars($data['date']); ?></td>
						<td><?php echo htmlspecialchars($data['start']); ?></td>
						<td><?php echo htmlspecialchars($data['end']); ?></td>
						<td><?php echo htmlspecialchars($data['desk']); ?></td>
						<td><span class="badge <?php echo $badgeClass; ?>"><?php echo $statusLabel; ?></span></td>
						<td>
							<div class="action-links">
								<a class="btn-action btn-edit" href="avizu_edit.php?id=<?php echo base64_encode($data['id_event']); ?>">EDIT</a>
								<a class="btn-action btn-delete" href="avizu_apga.php?id=<?php echo $data['id_event']; ?>">DELETE</a>
							</div>
						</td>
					</tr>
				<?php
					$no++; // Tambah 1 setiap kali looping
				}
				if (!$hasRows) {
				?>
					<tr>
						<td colspan="10" style="text-align: center; padding: 2rem; color: var(--text-muted);">No events found.</td>
					</tr>
				<?php
				}
				?>
				</tbody>
			</table>
		</div>

		<div class="pagination-wrapper">
			<ul class="pagination">
				<!-- LINK FIRST AND PREV -->
				<?php
				if ($page == 1) {
				?>
					<li class="disabled"><a href="#">ANTES</a></li>
					<li class="disabled"><a href="#">&laquo;</a></li>
				<?php
				} else {
					$link_prev = ($page > 1) ? $page - 1 : 1;
				?>
					<li><a href="avizu_fosai.php?page=1">ANTES</a></li>
					<li><a href="avizu_fosai.php?page=<?php echo $link_prev; ?>">&laquo;</a></li>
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
					$link_active = ($page == $i) ? ' class="active"' : '';
				?>
					<li<?php echo $link_active; ?>><a href="avizu_fosai.php?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
				<?php
				}
				?>
				<!-- LINK NEXT AND LAST -->
				<?php
				if ($page >= $jumlah_page) {
				?>
					<li class="disabled"><a href="#">&raquo;</a></li>
					<li class="disabled"><a href="#">DEPOIS</a></li>
				<?php
				} else {
					$link_next = ($page < $jumlah_page) ? $page + 1 : $jumlah_page;
				?>
					<li><a href="avizu_fosai.php?page=<?php echo $link_next; ?>">&raquo;</a></li>
					<li><a href="avizu_fosai.php?page=<?php echo $jumlah_page; ?>">DEPOIS</a></li>
				<?php
				}
				?>
			</ul>
		</div>
	</div>
</section>

<?php include 'footer.php'; ?>
