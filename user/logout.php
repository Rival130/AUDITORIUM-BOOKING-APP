<?php
require_once __DIR__ . '/../security.php';
app_require_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method not allowed.');
}
app_require_csrf();

$_SESSION = [];
$params = session_get_cookie_params();
if (ini_get('session.use_cookies')) {
  setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'] ?? 'Lax',
  ]);
}
session_destroy();
header('Location: ../admin/index.php');
exit;
