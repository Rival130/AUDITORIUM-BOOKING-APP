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
$password = isset($_POST['txtpassword']) && is_string($_POST['txtpassword']) ? $_POST['txtpassword'] : '';
$redirect = 'Location: index.php?mensajen=falla';

if ($username !== '' && strlen($username) <= 5000 && $password !== '' && strlen($password) <= 500) {
  try {
    $statement = $konek->prepare('SELECT id_user, username, password, email, nivel FROM user WHERE username = ? LIMIT 1');
    $statement->bind_param('s', $username);
    $statement->execute();
    $user = $statement->get_result()->fetch_assoc() ?: null;
    $statement->close();

    if ($user) {
      $storedPassword = (string)$user['password'];
      $passwordInfo = password_get_info($storedPassword);
      $isPasswordHash = $passwordInfo['algo'] !== null && $passwordInfo['algo'] !== 0;
      $passwordMatches = $isPasswordHash
        ? password_verify($password, $storedPassword)
        : hash_equals($storedPassword, $password);

      if ($passwordMatches && in_array($user['nivel'], ['admin', 'normal'], true)) {
        $newPasswordHash = $isPasswordHash && !password_needs_rehash($storedPassword, PASSWORD_DEFAULT)
          ? $storedPassword
          : password_hash($password, PASSWORD_DEFAULT);
        if (!hash_equals($storedPassword, $newPasswordHash)) {
          $updatePassword = $konek->prepare('UPDATE user SET password = ? WHERE id_user = ?');
          $userId = (int)$user['id_user'];
          $updatePassword->bind_param('si', $newPasswordHash, $userId);
          $updatePassword->execute();
          $updatePassword->close();
        }

        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['id'] = (int)$user['id_user'];
        $_SESSION['username'] = (string)$user['username'];
        $_SESSION['email'] = (string)$user['email'];
        $_SESSION['nivel'] = (string)$user['nivel'];
        $_SESSION['last_activity'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $redirect = $user['nivel'] === 'admin'
          ? 'Location: master.php'
          : 'Location: ../user/home.php';
      }
    }
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to authenticate user: ' . $exception->getMessage());
    $redirect = 'Location: index.php?mensajen=error';
  }
}

header($redirect);
exit;
