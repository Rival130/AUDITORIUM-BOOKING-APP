<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
require_once __DIR__ . '/../koneksaun.php';

$encodedId = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$decodedId = base64_decode($encodedId, true);
$idSource = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : $decodedId;
$id = filter_var($idSource, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$event = null;
$message = '';

if ($id !== false && $id !== null) {
  try {
    $select = $konek->prepare('SELECT id_event, title, responsavel, phone_nu, date, start, end, desk, status FROM book WHERE id_event = ? LIMIT 1');
    $select->bind_param('i', $id);
    $select->execute();
    $event = $select->get_result()->fetch_assoc() ?: null;
    $select->close();
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to load event for editing: ' . $exception->getMessage());
    $message = 'The event could not be loaded. Please try again later.';
  }
}

if (!$event && $message === '') {
  http_response_code(404);
  $message = 'Event not found.';
}

$values = $event ? [
  'title' => $event['title'],
  'organizer' => $event['responsavel'],
  'phone' => $event['phone_nu'],
  'date' => $event['date'],
  'start' => substr($event['start'], 0, 5),
  'end' => substr($event['end'], 0, 5),
  'description' => $event['desk'],
  'status' => $event['status'],
] : ['title' => '', 'organizer' => '', 'phone' => '', 'date' => '', 'start' => '', 'end' => '', 'description' => '', 'status' => 'not_accept'];
$textLength = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event) {
  app_require_csrf();
  foreach ($values as $key => $_) {
    $values[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
  }
  $validDate = DateTime::createFromFormat('!Y-m-d', $values['date']);
  $validTimes = preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $values['start']) === 1
    && preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $values['end']) === 1;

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
  }

  if ($message === '') {
    try {
      $dateCheck = $konek->prepare('SELECT id_event FROM book WHERE date = ? AND id_event <> ? LIMIT 1');
      $dateCheck->bind_param('si', $values['date'], $id);
      $dateCheck->execute();
      $dateCheck->store_result();
      if ($dateCheck->num_rows > 0) {
        $message = 'Another event or booking already exists for that date.';
      }
      $dateCheck->close();

      if ($message === '') {
        $update = $konek->prepare(
          'UPDATE book
           SET title = ?, responsavel = ?, phone_nu = ?, date = ?, start = ?, end = ?, desk = ?, status = ?
           WHERE id_event = ?'
        );
        $update->bind_param(
          'ssssssssi',
          $values['title'],
          $values['organizer'],
          $values['phone'],
          $values['date'],
          $values['start'],
          $values['end'],
          $values['description'],
          $values['status'],
          $id
        );
        $update->execute();
        $update->close();
        $_SESSION['event_flash'] = ['type' => 'success', 'message' => 'Event updated successfully.'];
        header('Location: avizu_fosai.php');
        exit;
      }
    } catch (mysqli_sql_exception $exception) {
      error_log('Unable to update event: ' . $exception->getMessage());
      $message = 'The event could not be updated. Please try again or contact an administrator.';
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $event) {
  $venue = 'FECT Auditorium';
  try {
    $venueResult = $konek->query('SELECT name, location FROM detail LIMIT 1');
    if ($venueData = $venueResult->fetch_assoc()) {
      $venue = trim($venueData['name'] . ' - ' . $venueData['location'], ' -');
    }
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to load auditorium location: ' . $exception->getMessage());
  }
}

include __DIR__ . '/header.php';
?>
<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Edit Event</h1>
          <?php if ($message !== '') { ?>
            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>
          <?php if ($event) { ?>
          <form method="post" data-confirm data-confirm-title="Save event changes?" data-confirm-message="Update this event and its approval status?" data-confirm-button="Save Changes">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
            <div class="mb-3">
              <label for="event-title" class="form-label fw-semibold">Event Title</label>
              <input id="event-title" type="text" name="title" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="event-organizer" class="form-label fw-semibold">Organizer</label>
                <input id="event-organizer" type="text" name="organizer" class="form-control" maxlength="500" required value="<?php echo htmlspecialchars($values['organizer'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-sm-6">
                <label for="event-phone" class="form-label fw-semibold">Phone Number</label>
                <input id="event-phone" type="text" name="phone" class="form-control" maxlength="20" required value="<?php echo htmlspecialchars($values['phone'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div>
            <div class="mb-3">
              <label for="event-date" class="form-label fw-semibold">Event Date</label>
              <input id="event-date" type="date" name="date" class="form-control" required value="<?php echo htmlspecialchars($values['date'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="event-start" class="form-label fw-semibold">Start Time</label>
                <input id="event-start" type="time" name="start" class="form-control" required value="<?php echo htmlspecialchars($values['start'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
              <div class="col-12 col-sm-6">
                <label for="event-end" class="form-label fw-semibold">End Time</label>
                <input id="event-end" type="time" name="end" class="form-control" required value="<?php echo htmlspecialchars($values['end'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div>
            <div class="mb-3">
              <label for="event-location" class="form-label fw-semibold">Location</label>
              <input id="event-location" class="form-control" readonly value="<?php echo htmlspecialchars($venue ?? 'FECT Auditorium', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
              <label for="event-description" class="form-label fw-semibold">Event Description</label>
              <textarea id="event-description" name="description" class="form-control" rows="4" maxlength="1000" required><?php echo htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            <div class="mb-4">
              <label for="event-status" class="form-label fw-semibold">Event Status</label>
              <select id="event-status" name="status" class="form-select" required>
                <option value="not_accept" <?php echo $values['status'] === 'not_accept' ? 'selected' : ''; ?>>Unconfirmed</option>
                <option value="accept" <?php echo $values['status'] === 'accept' ? 'selected' : ''; ?>>Confirmed</option>
              </select>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary px-4">Save Changes</button>
              <a href="avizu_fosai.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
          </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
