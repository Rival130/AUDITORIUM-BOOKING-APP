<?php
require_once __DIR__ . '/../security.php';
app_require_user();
require_once __DIR__ . '/../koneksaun.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method not allowed.');
}
app_require_csrf();

$title = isset($_POST['txttitle']) && is_string($_POST['txttitle']) ? trim($_POST['txttitle']) : '';
$organizer = isset($_POST['txtresp']) && is_string($_POST['txtresp']) ? trim($_POST['txtresp']) : '';
$phone = isset($_POST['txtphnumber']) && is_string($_POST['txtphnumber']) ? trim($_POST['txtphnumber']) : '';
$date = isset($_POST['date']) && is_string($_POST['date']) ? trim($_POST['date']) : '';
$start = isset($_POST['start']) && is_string($_POST['start']) ? trim($_POST['start']) : '';
$end = isset($_POST['end']) && is_string($_POST['end']) ? trim($_POST['end']) : '';
$description = isset($_POST['txtdesc']) && is_string($_POST['txtdesc']) ? trim($_POST['txtdesc']) : '';
$textLength = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
$validDate = DateTime::createFromFormat('!Y-m-d', $date);
$validTimes = preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $start) === 1
  && preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $end) === 1;
$message = '';

if ($title === '' || $textLength($title) > 500) {
  $message = 'Enter an event title of 1–500 characters.';
} elseif ($organizer === '' || $textLength($organizer) > 500) {
  $message = 'Enter an organizer name of 1–500 characters.';
} elseif ($phone === '' || $textLength($phone) > 20) {
  $message = 'Enter a phone number of 1–20 characters.';
} elseif ($description === '' || $textLength($description) > 1000) {
  $message = 'Enter an event description of 1–1000 characters.';
} elseif ($validDate === false || $validDate->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
  $message = 'Choose a valid event date that is not in the past.';
} elseif (!$validTimes || $end <= $start) {
  $message = 'Enter valid event times, with the end time after the start time.';
} else {
  try {
    $availability = $konek->prepare('SELECT id_event FROM book WHERE date = ? LIMIT 1');
    $availability->bind_param('s', $date);
    $availability->execute();
    $availability->store_result();
    $dateIsBooked = $availability->num_rows > 0;
    $availability->close();

    if ($dateIsBooked) {
      $message = 'Unable to book: that date is already booked.';
    } else {
      $userId = (int)($_SESSION['id'] ?? 0);
      if ($userId < 1) {
        http_response_code(401);
        exit('Please sign in again.');
      }
      $insert = $konek->prepare(
        "INSERT INTO book (title, id_user, responsavel, phone_nu, date, start, end, desk, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'not_accept')"
      );
      $insert->bind_param('sissssss', $title, $userId, $organizer, $phone, $date, $start, $end, $description);
      $insert->execute();
      $insert->close();
      $message = 'Booking request submitted. An administrator will review it.';
    }
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to create booking request: ' . $exception->getMessage());
    $message = 'Your booking request could not be submitted. Please try again later.';
  }
}

$_SESSION['booking_flash'] = [
  'type' => $message === 'Booking request submitted. An administrator will review it.' ? 'success' : 'danger',
  'message' => $message,
];
header('Location: booking-page.php');
exit;
