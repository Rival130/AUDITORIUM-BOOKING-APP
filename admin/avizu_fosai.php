<?php include 'header.php'; ?>

<section class="container-fluid px-0 admin-table-page" data-admin-table="book" data-csrf="<?php echo htmlspecialchars($_SESSION['admin_table_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
	<div class="card">
		<div class="card-body p-3 p-md-4">
			<?php if (isset($_SESSION['event_flash']) && is_array($_SESSION['event_flash'])) { $eventFlash = $_SESSION['event_flash']; unset($_SESSION['event_flash']); ?>
				<div class="alert alert-<?php echo in_array($eventFlash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $eventFlash['type'] : 'info'; ?>" role="status"><?php echo htmlspecialchars((string)($eventFlash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
			<?php } ?>
			<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
				<div>
					<span class="section-index">BOOKING MANAGEMENT</span>
					<h1 class="h4 fw-bold mb-0">LISTA EVENTU</h1>
				</div>
				<div class="d-flex flex-wrap gap-2">
					<a class="btn btn-outline-primary" href="announcement_fosai.php">Announcements</a>
					<a class="btn btn-primary" href="avizu_aum.php">Create Event</a>
				</div>
			</div>

			<div class="admin-table-tools">
				<div class="admin-table-search">
					<label class="visually-hidden" for="table-search">Search events</label>
					<input id="table-search" class="form-control" type="search" maxlength="200" data-table-search placeholder="Search title, organizer, ID, date..." autocomplete="off">
					<button class="btn btn-outline-secondary" type="button" data-clear-search aria-label="Clear search">Clear</button>
				</div>
				<div class="admin-table-filters">
					<label class="visually-hidden" for="event-status-filter">Filter by status</label>
					<select id="event-status-filter" class="form-select" data-filter="status">
						<option value="">All statuses</option>
						<option value="accept">Confirmed</option>
						<option value="not_accept">Unconfirmed</option>
					</select>
					<label class="admin-date-filter">From <input class="form-control" type="date" data-filter="date_from"></label>
					<label class="admin-date-filter">To <input class="form-control" type="date" data-filter="date_to"></label>
					<button class="btn btn-outline-secondary" type="button" data-clear-filters>Clear filters</button>
				</div>
				<div class="admin-table-meta">
					<span data-result-count aria-live="polite">Loading bookings...</span>
					<div class="admin-active-filters" data-active-filters aria-live="polite"></div>
				</div>
			</div>

			<div class="admin-bulk-toolbar" data-bulk-toolbar hidden>
				<strong><span data-selected-count>0</span> selected</strong>
				<div class="admin-bulk-controls">
					<label class="visually-hidden" for="bulk-event-status">Set selected booking status</label>
					<select id="bulk-event-status" class="form-select" data-bulk-value>
						<option value="accept">Set confirmed</option>
						<option value="not_accept">Set unconfirmed</option>
					</select>
					<button class="btn btn-primary" type="button" data-bulk-action="status">Update status</button>
					<button class="btn btn-outline-danger" type="button" data-bulk-action="delete">Delete selected</button>
					<button class="btn btn-outline-secondary" type="button" data-cancel-selection>Cancel</button>
				</div>
			</div>

			<div class="table-responsive admin-data-wrap" data-table-scroll>
				<table class="table table-striped table-hover align-middle mb-0 admin-table">
					<thead>
						<tr>
							<th class="admin-select-column"><input type="checkbox" class="form-check-input" data-select-all aria-label="Select all loaded events"></th>
							<th><button type="button" data-sort="id_event">ID</button></th>
							<th><button type="button" data-sort="title">TITLE</button></th>
							<th><button type="button" data-sort="responsavel">ORGANIZER</button></th>
							<th><button type="button" data-sort="phone_nu">PHONE</button></th>
							<th><button type="button" data-sort="date">DATE</button></th>
							<th><button type="button" data-sort="start">START</button></th>
							<th><button type="button" data-sort="end">END</button></th>
							<th><button type="button" data-sort="desk">DESCRIPTION</button></th>
							<th><button type="button" data-sort="status">STATUS</button></th>
							<th>ACTION</th>
						</tr>
					</thead>
					<tbody data-table-body>
						<tr><td colspan="11" class="admin-table-message">Loading bookings...</td></tr>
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
