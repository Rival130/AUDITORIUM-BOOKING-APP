<?php include '../koneksaun.php';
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
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <header class="admin-topbar">
    <div class="topbar-left">
      <button type="button" class="sidebar-toggle" id="adminSidebarToggle" aria-label="Toggle sidebar menu" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <a href="master.php" class="header-dashboard">
        <img src="../img/logobooking.png" alt="logo">
        <h2 class="dash-title">Admin Dashboard</h2>
      </a>
    </div>

    <a href="logout.php" class="topbar-logout">Log Out</a>
  </header>

  <div class="admin-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin sidebar navigation">
      <div>
        <div class="sidebar-section-label">Navigation</div>
        <ul class="sidebar-nav">
          <li>
            <a href="master.php" class="sidebar-link <?php echo ($current_page === 'master.php') ? 'is-active' : ''; ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
              <span>Home</span>
            </a>
          </li>
          <li>
            <a href="avizu_fosai.php" class="sidebar-link <?php echo ($current_page === 'avizu_fosai.php' || $current_page === 'avizu_edit.php' || $current_page === 'avizu_aum.php') ? 'is-active' : ''; ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
              </svg>
              <span>Lista Eventu</span>
            </a>
          </li>
          <li>
            <a href="user_fosai.php" class="sidebar-link <?php echo ($current_page === 'user_fosai.php' || $current_page === 'user_edit.php' || $current_page === 'user_aum.php') ? 'is-active' : ''; ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
              <span>Lista User</span>
            </a>
          </li>
        </ul>
      </div>

      <div class="sidebar-footer-link">
        <a href="logout.php" class="sidebar-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
          <span>Log Out</span>
        </a>
      </div>
    </aside>

    <main class="admin-main">
