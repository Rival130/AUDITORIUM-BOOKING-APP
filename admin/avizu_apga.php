<?php
require_once __DIR__ . '/../security.php';
app_start_session();
if (($_SESSION['nivel'] ?? '') !== 'admin' || (int)($_SESSION['id'] ?? 0) < 1) {
  header('Location: index.php');
  exit;
}
header('Location: ' . (($_SESSION['nivel'] ?? '') === 'admin' ? 'avizu_fosai.php' : 'index.php'));
exit;
