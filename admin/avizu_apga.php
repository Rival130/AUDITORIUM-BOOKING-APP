<?php
session_start();
header('Location: ' . (($_SESSION['nivel'] ?? '') === 'admin' ? 'avizu_fosai.php' : 'index.php'));
exit;
