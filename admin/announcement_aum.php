<?php
session_start();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}

include 'header.php';

$message = '';
$messageType = '';
$days = [
  'SEGUNDA - FEIRA',
  'TERCA - FEIRA',
  'QUARTA - FEIRA',
  'QUINTA - FEIRA',
  'SEXTA - FEIRA',
  'SABADO',
  'DOMINGO',
];
$values = [
  'day' => '',
  'title' => '',
  'description' => '',
  'date' => '',
  'status' => 'draft',
];
$author = trim((string)($_SESSION['username'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($values as $key => $_) {
    $values[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
  }

  $textLength = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
  $validDate = DateTime::createFromFormat('!Y-m-d', $values['date']);

  if (!in_array($values['day'], $days, true)) {
    $message = 'Choose a valid announcement day.';
  } elseif ($values['title'] === '' || $textLength($values['title']) > 500) {
    $message = 'Enter an announcement title of 1–500 characters.';
  } elseif ($values['description'] === '' || strlen($values['description']) > 65535) {
    $message = 'Enter an announcement description of 1–65535 bytes.';
  } elseif ($validDate === false || $validDate->format('Y-m-d') !== $values['date']) {
    $message = 'Enter a valid publication date.';
  } elseif ($author === '' || $textLength($author) > 255) {
    $message = 'Your admin session has expired. Please sign in again.';
  } elseif (!in_array($values['status'], ['draft', 'published'], true)) {
    $message = 'Choose a valid announcement status.';
  }

  if ($message === '') {
    try {
      $insert = $konek->prepare('INSERT INTO tbla_avizu (loron, titulu_avizu, deskrisaun_avizu, data_publika, user, status) VALUES (?, ?, ?, ?, ?, ?)');
      $insert->bind_param(
        'ssssss',
        $values['day'],
        $values['title'],
        $values['description'],
        $values['date'],
        $author,
        $values['status']
      );
      $insert->execute();
      $message = 'Announcement saved successfully.';
      $messageType = 'success';
      foreach ($values as $key => $_) {
        $values[$key] = $key === 'status' ? 'draft' : '';
      }
    } catch (mysqli_sql_exception $exception) {
      error_log('Unable to create announcement: ' . $exception->getMessage());
      $message = 'The announcement could not be saved. Please try again or contact an administrator.';
    }
  }
}
?>

<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Create Announcement</h1>

          <?php if ($message !== '') { ?>
            <div class="alert alert-<?php echo $messageType !== '' ? $messageType : 'danger'; ?>" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>

          <form method="POST">
            <div class="mb-3">
              <label for="announcement-day" class="form-label fw-semibold small">Day</label>
              <select id="announcement-day" name="day" class="form-select" required>
                <option value="">Choose a day</option>
                <?php foreach ($days as $day) { ?>
                  <option value="<?php echo htmlspecialchars($day, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $values['day'] === $day ? 'selected' : ''; ?>><?php echo htmlspecialchars($day, ENT_QUOTES, 'UTF-8'); ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="announcement-title" class="form-label fw-semibold small">Title</label>
              <input id="announcement-title" type="text" name="title" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="mb-3">
              <label for="announcement-description" class="form-label fw-semibold small">Description</label>
              <textarea id="announcement-description" name="description" class="form-control" rows="5" maxlength="16000" required><?php echo htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-12 col-sm-6">
                <label for="announcement-date" class="form-label fw-semibold small">Publication Date</label>
                <input id="announcement-date" type="date" name="date" class="form-control" required value="<?php echo htmlspecialchars($values['date'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-sm-6">
                <label for="announcement-author" class="form-label fw-semibold small">Author</label>
                <input id="announcement-author" type="text" class="form-control" readonly value="<?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div>

            <div class="mb-4">
              <label for="announcement-status" class="form-label fw-semibold small">Status</label>
              <select id="announcement-status" name="status" class="form-select" required>
                <option value="draft" <?php echo $values['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?php echo $values['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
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

<?php include 'footer.php'; ?>
