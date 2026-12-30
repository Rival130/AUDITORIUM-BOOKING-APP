<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}

header('Location: user_fosai.php');
exit;
