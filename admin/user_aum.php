<?php
session_start();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}

header('Location: user_fosai.php');
exit;
