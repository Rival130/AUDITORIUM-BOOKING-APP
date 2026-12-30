<?php include 'header.php'; ?>

<section class="container-fluid px-0 admin-table-page" data-admin-table="user" data-csrf="<?php echo htmlspecialchars($_SESSION['admin_table_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
	<div class="card">
		<div class="card-body p-3 p-md-4">
			<?php if (isset($_SESSION['user_flash']) && is_array($_SESSION['user_flash'])) { $userFlash = $_SESSION['user_flash']; unset($_SESSION['user_flash']); ?>
				<div class="alert alert-<?php echo in_array($userFlash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $userFlash['type'] : 'info'; ?>" role="status"><?php echo htmlspecialchars((string)($userFlash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
			<?php } ?>
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
				<div>
					<span class="section-index">ACCOUNT MANAGEMENT</span>
					<h1 class="h4 fw-bold mb-0">LISTA USER</h1>
				</div>
			</div>

			<div class="admin-table-tools">
				<div class="admin-table-search">
					<label class="visually-hidden" for="table-search">Search users</label>
					<input id="table-search" class="form-control" type="search" maxlength="200" data-table-search placeholder="Search username, ID, email..." autocomplete="off">
					<button class="btn btn-outline-secondary" type="button" data-clear-search aria-label="Clear search">Clear</button>
				</div>
				<div class="admin-table-filters">
					<label class="visually-hidden" for="user-role-filter">Filter by account level</label>
					<select id="user-role-filter" class="form-select" data-filter="role">
						<option value="">All account levels</option>
						<option value="admin">Admin</option>
						<option value="normal">Normal</option>
					</select>
					<button class="btn btn-outline-secondary" type="button" data-clear-filters>Clear filters</button>
				</div>
				<div class="admin-table-meta">
					<span data-result-count aria-live="polite">Loading users...</span>
					<div class="admin-active-filters" data-active-filters aria-live="polite"></div>
				</div>
			</div>

			<div class="admin-bulk-toolbar" data-bulk-toolbar hidden>
				<strong><span data-selected-count>0</span> selected</strong>
				<div class="admin-bulk-controls">
					<label class="visually-hidden" for="bulk-user-role">Set selected account level</label>
					<select id="bulk-user-role" class="form-select" data-bulk-value>
						<option value="normal">Set normal</option>
						<option value="admin">Set admin</option>
					</select>
					<button class="btn btn-primary" type="button" data-bulk-action="role">Update level</button>
					<button class="btn btn-outline-danger" type="button" data-bulk-action="delete">Delete selected</button>
					<button class="btn btn-outline-secondary" type="button" data-cancel-selection>Cancel</button>
				</div>
			</div>

			<div class="table-responsive admin-data-wrap" data-table-scroll>
				<table class="table table-striped table-hover align-middle mb-0 admin-table">
					<thead>
						<tr>
							<th class="admin-select-column"><input type="checkbox" class="form-check-input" data-select-all aria-label="Select all loaded users"></th>
							<th><button type="button" data-sort="id_user">ID</button></th>
							<th><button type="button" data-sort="username">USERNAME</button></th>
							<th><button type="button" data-sort="email">EMAIL</button></th>
							<th><button type="button" data-sort="nivel">LEVEL</button></th>
							<th>ACTION</th>
						</tr>
					</thead>
					<tbody data-table-body>
						<tr><td colspan="6" class="admin-table-message">Loading users...</td></tr>
					</tbody>
				</table>
				<div class="admin-table-loader" data-table-loader hidden>Loading more records...</div>
				<div class="admin-table-sentinel" data-table-sentinel aria-hidden="true"></div>
				<div class="admin-table-end" data-table-end hidden>End of results</div>
			</div>
			<div class="admin-table-error" data-table-error role="alert" hidden></div>
			<button class="btn btn-outline-secondary" type="button" data-retry hidden>Retry loading</button>
			<div class="admin-table-notice" data-table-notice role="status" aria-live="polite"></div>
		</div>
	</div>
</section>

<script src="table.js?v=20261228-table-features-2" defer></script>
<?php include 'footer.php'; ?>
