<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
require_once __DIR__ . '/../koneksaun.php';
require_once __DIR__ . '/../content.php';

$values = [
  'title' => '',
  'description' => '',
  'date' => date('Y-m-d'),
  'priority' => 'normal',
  'status' => 'draft',
];
$message = '';
$author = trim((string)($_SESSION['username'] ?? ''));
$textLength = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  app_require_csrf();
  foreach ($values as $key => $_) {
    $values[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
  }
  $safeDescription = app_sanitize_rich_text($values['description']);
  $plainDescription = trim(app_rich_text_plain($values['description']));
  $validDate = DateTime::createFromFormat('!Y-m-d', $values['date']);

  if ($values['title'] === '' || $textLength($values['title']) > 500) {
    $message = 'Enter an announcement title of 1–500 characters.';
  } elseif ($plainDescription === '' || strlen($safeDescription) > 65535) {
    $message = 'Enter an announcement description of 1–65535 bytes.';
  } elseif ($validDate === false || $validDate->format('Y-m-d') !== $values['date']) {
    $message = 'Enter a valid publication date.';
  } elseif ($author === '' || $textLength($author) > 255) {
    $message = 'Your admin session has expired. Please sign in again.';
  } elseif (!in_array($values['priority'], ['normal', 'important', 'urgent'], true)) {
    $message = 'Choose a valid announcement priority.';
  } elseif (!in_array($values['status'], ['draft', 'published', 'archived'], true)) {
    $message = 'Choose a valid announcement status.';
  }

  if ($message === '') {
    try {
      $day = strtoupper($validDate->format('l'));
      $insert = $konek->prepare(
        'INSERT INTO tbla_avizu (loron, titulu_avizu, deskrisaun_avizu, data_publika, user, priority, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
      );
      $insert->bind_param(
        'sssssss',
        $day,
        $values['title'],
        $safeDescription,
        $values['date'],
        $author,
        $values['priority'],
        $values['status']
      );
      $insert->execute();
      $insert->close();
      $_SESSION['announcement_flash'] = ['type' => 'success', 'message' => 'Announcement created successfully.'];
      header('Location: announcement_fosai.php');
      exit;
    } catch (mysqli_sql_exception $exception) {
      error_log('Unable to create announcement: ' . $exception->getMessage());
      $message = 'The announcement could not be saved. Please try again or contact an administrator.';
    }
  }
}

include __DIR__ . '/header.php';
?>

<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Create Announcement</h1>

          <?php if ($message !== '') { ?>
            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>

          <form method="post" data-confirm data-confirm-title="Create announcement?" data-confirm-message="Save this announcement with the selected visibility?" data-confirm-button="Create Announcement">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <div class="mb-3">
              <label for="announcement-title" class="form-label fw-semibold">Announcement Title</label>
              <input id="announcement-title" type="text" name="title" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label fw-semibold">Description / Rich Text Content</label>
              <textarea id="alamat" name="description" class="form-control" rows="8" maxlength="65535" required><?php echo htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
              <div class="form-text">Scripts and unsafe links are removed before content is saved or displayed.</div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12 col-md-4">
                <label for="announcement-date" class="form-label fw-semibold">Publication Date</label>
                <input id="announcement-date" type="date" name="date" class="form-control" required value="<?php echo htmlspecialchars($values['date'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-md-4">
                <label for="announcement-author" class="form-label fw-semibold">Author</label>
                <input id="announcement-author" type="text" class="form-control" readonly value="<?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-md-4">
                <label for="announcement-priority" class="form-label fw-semibold">Priority</label>
                <select id="announcement-priority" name="priority" class="form-select" required>
                  <?php foreach (['normal' => 'Normal', 'important' => 'Important', 'urgent' => 'Urgent'] as $value => $label) { ?>
                    <option value="<?php echo $value; ?>" <?php echo $values['priority'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="mb-4">
              <label for="announcement-status" class="form-label fw-semibold">Status</label>
              <select id="announcement-status" name="status" class="form-select" required>
                <?php foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label) { ?>
                  <option value="<?php echo $value; ?>" <?php echo $values['status'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary px-4 fw-semibold">Save Announcement</button>
              <a href="announcement_fosai.php" class="btn btn-outline-secondary px-4 fw-semibold">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
