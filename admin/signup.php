<?php
require_once __DIR__ . '/../security.php';
app_start_session();
require_once __DIR__ . '/../koneksaun.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method not allowed.');
}
app_require_csrf();

$username = isset($_POST['txtusername']) && is_string($_POST['txtusername']) ? trim($_POST['txtusername']) : '';
$email = isset($_POST['txtemail']) && is_string($_POST['txtemail']) ? trim($_POST['txtemail']) : '';
$password = isset($_POST['txtpassword']) && is_string($_POST['txtpassword']) ? $_POST['txtpassword'] : '';
$message = '';

if ($username === '' || strlen($username) > 100) {
  $message = 'Enter a username of 1–100 characters.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 500) {
  $message = 'Enter a valid email address.';
} elseif (strlen($password) < 12 || strlen($password) > 500) {
  $message = 'Choose a password with at least 12 characters.';
} else {
  try {
    $existing = $konek->prepare('SELECT id_user FROM user WHERE username = ? OR email = ? LIMIT 1');
    $existing->bind_param('ss', $username, $email);
    $existing->execute();
    $existing->store_result();
    $alreadyExists = $existing->num_rows > 0;
    $existing->close();

    if ($alreadyExists) {
      $message = 'An account with that username or email already exists.';
    } else {
      $passwordHash = password_hash($password, PASSWORD_DEFAULT);
      $insert = $konek->prepare("INSERT INTO user (username, password, email, nivel) VALUES (?, ?, ?, 'normal')");
      $insert->bind_param('sss', $username, $passwordHash, $email);
      $insert->execute();
      $insert->close();
      $_SESSION['signup_message'] = ['type' => 'success', 'message' => 'Account created. You can now sign in.'];
      header('Location: index.php');
      exit;
    }
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to register user: ' . $exception->getMessage());
    $message = 'The account could not be created. Please try again later.';
  }
}

$_SESSION['signup_message'] = ['type' => 'danger', 'message' => $message];
header('Location: signin.php');
exit;
