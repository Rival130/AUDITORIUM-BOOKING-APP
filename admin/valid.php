<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
header('Location: master.php');
exit;