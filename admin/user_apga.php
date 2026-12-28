<?php
session_start();
header('Location: ' . (($_SESSION['nivel'] ?? '') === 'admin' ? 'user_fosai.php' : 'index.php'));
exit;
