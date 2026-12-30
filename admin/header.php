<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
if (empty($_SESSION['admin_table_csrf'])) {
  $_SESSION['admin_table_csrf'] = bin2hex(random_bytes(32));
}
include '../koneksaun.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Page &mdash; Auditorium Booking</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="all,follow">
  <link rel="icon" type="image/png" href="../img/logofect.png?v=20261230-fect">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=20261228-tables">
</head>

<body class="d-flex flex-column min-vh-100">

  <header class="sticky-top">
    <nav class="navbar navbar-dark bg-primary shadow-sm" aria-label="Admin top navigation">
      <div class="container-fluid px-3 px-md-4">
        <div class="d-flex align-items-center gap-2">
          <button id="adminMenuToggle" class="btn btn-outline-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle sidebar menu">
            <span class="navbar-toggler-icon" style="width: 1.15em; height: 1.15em;"></span>
          </button>

          <a href="master.php" class="navbar-brand d-flex align-items-center gap-2 fw-bold mb-0">
            <img src="../img/logobooking.png" alt="logo" height="32" class="bg-white rounded p-1">
            <span class="fs-6">Admin Dashboard</span>
          </a>
        </div>

        <form method="post" action="logout.php">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" class="btn admin-top-logout btn-outline-light btn-sm fw-semibold px-3" data-confirm data-confirm-title="Log out?" data-confirm-message="Are you sure you want to log out?" data-confirm-button="Log Out">Log Out</button>
        </form>
      </div>
    </nav>
  </header>

  <div class="d-flex flex-grow-1">
    <aside class="offcanvas-lg offcanvas-start bg-white border-end admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
      <div class="offcanvas-header border-bottom d-lg-none">
        <h5 class="offcanvas-title fw-bold" id="adminSidebarLabel">Admin Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body p-3 d-flex flex-column w-100">
        <div class="text-uppercase text-body-secondary fw-bold mb-2 px-2" style="font-size: 0.72rem; letter-spacing: 0.06em;">Navigation</div>
        <ul class="nav nav-pills flex-column gap-1 mb-auto">
          <li class="nav-item">
            <a href="master.php" class="nav-link <?php echo ($current_page === 'master.php') ? 'active' : ''; ?>">
              Home
            </a>
          </li>
          <li class="nav-item">
            <a href="avizu_fosai.php" class="nav-link <?php echo ($current_page === 'avizu_fosai.php' || $current_page === 'avizu_edit.php' || $current_page === 'avizu_aum.php') ? 'active' : ''; ?>">
              Lista Eventu
            </a>
          </li>
          <li class="nav-item">
            <a href="announcement_fosai.php" class="nav-link <?php echo ($current_page === 'announcement_fosai.php' || $current_page === 'announcement_aum.php') ? 'active' : ''; ?>">
              Announcements
            </a>
          </li>
          <li class="nav-item">
            <a href="user_fosai.php" class="nav-link <?php echo ($current_page === 'user_fosai.php' || $current_page === 'user_edit.php' || $current_page === 'user_aum.php') ? 'active' : ''; ?>">
              Lista User
            </a>
          </li>
        </ul>

        <div class="border-top pt-3 mt-3">
          <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" class="btn btn-outline-secondary btn-sm w-100 fw-semibold" data-confirm data-confirm-title="Log out?" data-confirm-message="Are you sure you want to log out?" data-confirm-button="Log Out">Log Out</button>
          </form>
        </div>
      </div>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4 min-w-0">
