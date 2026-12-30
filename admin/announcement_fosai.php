<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
require_once __DIR__ . '/../koneksaun.php';
require_once __DIR__ . '/../content.php';

$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
$priority = isset($_GET['priority']) && is_string($_GET['priority']) ? $_GET['priority'] : '';
$sort = isset($_GET['sort']) && is_string($_GET['sort']) ? $_GET['sort'] : 'date';
$direction = isset($_GET['direction']) && strtolower((string)$_GET['direction']) === 'asc' ? 'ASC' : 'DESC';
$sortColumns = [
  'title' => 'titulu_avizu',
  'date' => 'data_publika',
  'author' => 'user',
  'priority' => 'priority',
  'status' => 'status',
];
$sort = isset($sortColumns[$sort]) ? $sort : 'date';
$status = in_array($status, ['draft', 'published', 'archived'], true) ? $status : '';
$priority = in_array($priority, ['normal', 'important', 'urgent'], true) ? $priority : '';
$announcements = [];
$loadError = false;

if (isset($_SESSION['announcement_flash']) && is_array($_SESSION['announcement_flash'])) {
  $flash = $_SESSION['announcement_flash'];
  unset($_SESSION['announcement_flash']);
} else {
  $flash = null;
}

try {
  $conditions = [];
  $parameters = [];
  if ($query !== '') {
    $conditions[] = '(titulu_avizu LIKE ? OR deskrisaun_avizu LIKE ? OR user LIKE ?)';
    $searchValue = '%' . $query . '%';
    array_push($parameters, $searchValue, $searchValue, $searchValue);
  }
  if ($status !== '') {
    $conditions[] = 'status = ?';
    $parameters[] = $status;
  }
  if ($priority !== '') {
    $conditions[] = 'priority = ?';
    $parameters[] = $priority;
  }
  $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
  $sql = 'SELECT id_avizu, titulu_avizu, deskrisaun_avizu, data_publika, user, priority, status
          FROM tbla_avizu' . $where . ' ORDER BY ' . $sortColumns[$sort] . ' ' . $direction . ', id_avizu DESC';
  $statement = $konek->prepare($sql);
  $statement->execute($parameters);
  $result = $statement->get_result();
  while ($row = $result->fetch_assoc()) {
    $announcements[] = $row;
  }
  $statement->close();
} catch (mysqli_sql_exception $exception) {
  error_log('Unable to load announcements: ' . $exception->getMessage());
  $loadError = true;
}

include __DIR__ . '/header.php';
?>

<section class="container-fluid px-0 admin-announcements-page" style="max-width: 1200px;">
  <div class="card">
    <div class="card-body p-3 p-md-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
          <span class="section-index">CONTENT MANAGEMENT</span>
          <h1 class="h4 fw-bold mb-0">Announcements</h1>
        </div>
        <a class="btn btn-primary" href="announcement_aum.php">Create Announcement</a>
      </div>

      <?php if (is_array($flash)) { ?>
        <div class="alert alert-<?php echo in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $flash['type'] : 'info'; ?>" role="status"><?php echo htmlspecialchars((string)($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
      <?php } ?>
      <?php if ($loadError) { ?>
        <div class="alert alert-danger" role="alert">Announcements could not be loaded. Please try again or contact an administrator.</div>
      <?php } else { ?>
        <form method="get" class="admin-announcement-filters mb-3">
          <div class="flex-grow-1">
            <label class="visually-hidden" for="announcement-search">Search announcements</label>
            <input id="announcement-search" name="q" class="form-control" type="search" maxlength="200" value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search title, description, author">
          </div>
          <div>
            <label class="visually-hidden" for="announcement-status-filter">Filter by status</label>
            <select id="announcement-status-filter" name="status" class="form-select">
              <option value="">All statuses</option>
              <?php foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label) { ?>
                <option value="<?php echo $value; ?>" <?php echo $status === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label class="visually-hidden" for="announcement-priority-filter">Filter by priority</label>
            <select id="announcement-priority-filter" name="priority" class="form-select">
              <option value="">All priorities</option>
              <?php foreach (['normal' => 'Normal', 'important' => 'Important', 'urgent' => 'Urgent'] as $value => $label) { ?>
                <option value="<?php echo $value; ?>" <?php echo $priority === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label class="visually-hidden" for="announcement-sort">Sort by</label>
            <select id="announcement-sort" name="sort" class="form-select">
              <?php foreach (['date' => 'Publication date', 'title' => 'Title', 'author' => 'Author', 'priority' => 'Priority', 'status' => 'Status'] as $value => $label) { ?>
                <option value="<?php echo $value; ?>" <?php echo $sort === $value ? 'selected' : ''; ?>>Sort: <?php echo $label; ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label class="visually-hidden" for="announcement-direction">Sort direction</label>
            <select id="announcement-direction" name="direction" class="form-select">
              <option value="desc" <?php echo $direction === 'DESC' ? 'selected' : ''; ?>>Descending</option>
              <option value="asc" <?php echo $direction === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
            </select>
          </div>
          <button type="submit" class="btn btn-outline-primary">Apply</button>
          <a class="btn btn-outline-secondary" href="announcement_fosai.php">Reset</a>
        </form>

        <?php if ($announcements === []) { ?>
          <p class="text-body-secondary mb-0">No announcements match these filters.</p>
        <?php } else { ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th scope="col">Title</th>
                  <th scope="col">Publication Date</th>
                  <th scope="col">Author</th>
                  <th scope="col">Priority</th>
                  <th scope="col">Status</th>
                  <th scope="col">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($announcements as $announcement) {
                  $currentStatus = in_array($announcement['status'], ['draft', 'published', 'archived'], true) ? $announcement['status'] : 'draft';
                  $currentPriority = in_array($announcement['priority'], ['normal', 'important', 'urgent'], true) ? $announcement['priority'] : 'normal';
                ?>
                  <tr>
                    <td class="announcement-admin-title">
                      <strong><?php echo htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8'); ?></strong>
                      <div class="small text-body-secondary"><?php echo htmlspecialchars(app_rich_text_excerpt($announcement['deskrisaun_avizu'], 120), ENT_QUOTES, 'UTF-8'); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($announcement['user'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="badge text-bg-warning"><?php echo htmlspecialchars(ucfirst($currentPriority), ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars(ucfirst($currentStatus), ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td>
                      <div class="announcement-row-actions">
                        <a class="btn btn-sm btn-outline-primary" href="announcement_edit.php?id=<?php echo (int)$announcement['id_avizu']; ?>">Edit</a>
                        <form method="post" action="announcement_action.php">
                          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                          <input type="hidden" name="id" value="<?php echo (int)$announcement['id_avizu']; ?>">
                          <input type="hidden" name="action" value="status">
                          <button type="submit" name="status" value="<?php echo $currentStatus === 'published' ? 'draft' : 'published'; ?>" class="btn btn-sm btn-outline-success" data-confirm data-confirm-title="<?php echo $currentStatus === 'published' ? 'Unpublish announcement?' : 'Publish announcement?'; ?>" data-confirm-message="<?php echo $currentStatus === 'published' ? 'This announcement will no longer be visible to public visitors.' : 'This announcement will become visible to public visitors.'; ?>" data-confirm-button="<?php echo $currentStatus === 'published' ? 'Unpublish' : 'Publish'; ?>"><?php echo $currentStatus === 'published' ? 'Unpublish' : 'Publish'; ?></button>
                        </form>
                        <form method="post" action="announcement_action.php">
                          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                          <input type="hidden" name="id" value="<?php echo (int)$announcement['id_avizu']; ?>">
                          <input type="hidden" name="action" value="delete">
                          <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm data-confirm-title="Delete announcement?" data-confirm-message="Are you sure you want to delete this announcement? This action cannot be undone." data-confirm-button="Confirm Delete">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
