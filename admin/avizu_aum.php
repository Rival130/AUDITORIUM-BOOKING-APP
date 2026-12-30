<?php
require_once __DIR__ . '/../security.php';
app_require_admin();

include 'header.php';

$message = '';
$messageType = '';
$values = [
  'title' => '',
  'organizer' => '',
  'phone' => '',
  'date' => '',
  'start' => '',
  'end' => '',
  'description' => '',
  'status' => 'not_accept',
];
$venue = 'FECT Auditorium';
$venueResult = mysqli_query($konek, 'SELECT name, location FROM detail LIMIT 1');
if ($venueResult && ($venueData = mysqli_fetch_assoc($venueResult))) {
  $venue = trim($venueData['name'] . ' - ' . $venueData['location'], ' -');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  app_require_csrf();
  foreach ($values as $key => $_) {
    $values[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
  }

  $textLength = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
  $validDate = DateTime::createFromFormat('!Y-m-d', $values['date']);
  $validTimes = preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $values['start']) === 1
    && preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $values['end']) === 1;
  $userId = (int)($_SESSION['id'] ?? 0);

  if ($values['title'] === '' || $textLength($values['title']) > 500) {
    $message = 'Enter an event title of 1–500 characters.';
  } elseif ($values['organizer'] === '' || $textLength($values['organizer']) > 500) {
    $message = 'Enter an organizer name of 1–500 characters.';
  } elseif ($values['phone'] === '' || $textLength($values['phone']) > 20) {
    $message = 'Enter a phone number of 1–20 characters.';
  } elseif ($values['description'] === '' || $textLength($values['description']) > 1000) {
    $message = 'Enter an event description of 1–1000 characters.';
  } elseif ($validDate === false || $validDate->format('Y-m-d') !== $values['date']) {
    $message = 'Enter a valid event date.';
  } elseif (!$validTimes || $values['end'] <= $values['start']) {
    $message = 'Enter valid event times, with the end time after the start time.';
  } elseif (!in_array($values['status'], ['accept', 'not_accept'], true)) {
    $message = 'Choose a valid event status.';
  } elseif ($userId < 1) {
    $message = 'Your admin session has expired. Please sign in again.';
  }

  if ($message === '') {
    try {
      $dateCheck = $konek->prepare('SELECT id_event FROM book WHERE date = ? LIMIT 1');
      $dateCheck->bind_param('s', $values['date']);
      $dateCheck->execute();
      $dateCheck->store_result();

      if ($dateCheck->num_rows > 0) {
        $message = 'An event or booking already exists for that date.';
      } else {
        $insert = $konek->prepare('INSERT INTO book (id_user, title, responsavel, phone_nu, date, start, end, desk, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $insert->bind_param(
          'issssssss',
          $userId,
          $values['title'],
          $values['organizer'],
          $values['phone'],
          $values['date'],
          $values['start'],
          $values['end'],
          $values['description'],
          $values['status']
        );
        $insert->execute();
        $message = 'Event created successfully.';
        $messageType = 'success';
        foreach ($values as $key => $_) {
          $values[$key] = $key === 'status' ? 'not_accept' : '';
        }
      }
      $dateCheck->close();
    } catch (mysqli_sql_exception $exception) {
      error_log('Unable to create event: ' . $exception->getMessage());
      $message = 'The event could not be saved. Please try again or contact an administrator.';
    }
  }
}
?>

<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Create Event</h1>

          <?php if ($message !== '') { ?>
            <div class="alert alert-<?php echo $messageType !== '' ? $messageType : 'danger'; ?>" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>

          <form method="POST" data-confirm data-confirm-title="Create event?" data-confirm-message="Create this event with the selected confirmation status?" data-confirm-button="Create Event">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <div class="mb-3">
              <label for="event-title" class="form-label fw-semibold small">Event Title</label>
              <input id="event-title" type="text" name="title" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="event-organizer" class="form-label fw-semibold small">Organizer</label>
                <input id="event-organizer" type="text" name="organizer" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['organizer'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-sm-6">
                <label for="event-phone" class="form-label fw-semibold small">Phone Number</label>
                <input id="event-phone" type="text" name="phone" class="form-control" maxlength="20" required value="<?php echo htmlspecialchars($values['phone'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div>

            <div class="mb-3">
              <label for="event-date" class="form-label fw-semibold small">Event Date</label>
              <input id="event-date" type="date" name="date" class="form-control" required value="<?php echo htmlspecialchars($values['date'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="event-start" class="form-label fw-semibold small">Start Time</label>
                <input id="event-start" type="time" name="start" class="form-control" required value="<?php echo htmlspecialchars($values['start'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-sm-6">
                <label for="event-end" class="form-label fw-semibold small">End Time</label>
                <input id="event-end" type="time" name="end" class="form-control" required value="<?php echo htmlspecialchars($values['end'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div>

            <div class="mb-3">
              <label for="event-location" class="form-label fw-semibold small">Location</label>
              <input id="event-location" type="text" class="form-control" readonly value="<?php echo htmlspecialchars($venue, ENT_QUOTES, 'UTF-8'); ?>">
              <div class="form-text">The auditorium location is managed in venue details.</div>
            </div>

            <div class="mb-3">
              <label for="event-description" class="form-label fw-semibold small">Event Description</label>
              <textarea id="event-description" name="description" class="form-control" rows="4" maxlength="1000" required><?php echo htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="mb-4">
              <label for="event-status" class="form-label fw-semibold small">Event Status</label>
              <select id="event-status" name="status" class="form-select" required>
                <option value="not_accept" <?php echo $values['status'] === 'not_accept' ? 'selected' : ''; ?>>Unconfirmed</option>
                <option value="accept" <?php echo $values['status'] === 'accept' ? 'selected' : ''; ?>>Confirmed</option>
              </select>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary px-4 fw-semibold">Create Event</button>
              <a href="avizu_fosai.php" class="btn btn-outline-secondary px-4 fw-semibold">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
