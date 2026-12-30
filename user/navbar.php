<?php $current_user_page = basename($_SERVER['PHP_SELF']); ?>
<header class="sticky-top">
    <nav class="navbar navbar-expand-md navbar-dark site-navbar shadow-sm" aria-label="User navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="home.php">
                <span class="d-flex align-items-center gap-1 bg-white rounded p-1">
                    <img src="../img/fect.png" alt="FECT" height="24">
                    <img src="../img/logofect.png" alt="FECT Logo" height="24">
                </span>
                <span class="fs-6">AUDITORIUM BOOKING</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="userNavbar">
                <ul class="navbar-nav ms-auto align-items-md-center gap-1 gap-md-2 pt-2 pt-md-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_user_page === 'home.php') ? 'active fw-semibold' : ''; ?>" href="home.php"><i class="bi bi-house-door me-1"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_user_page === 'booking-page.php') ? 'active fw-semibold' : ''; ?>" href="booking-page.php"><i class="bi bi-calendar-plus me-1"></i>Book now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="home.php#announcements"><i class="bi bi-megaphone me-1"></i>Announcements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_user_page === 'detail-page.php') ? 'active fw-semibold' : ''; ?>" href="detail-page.php"><i class="bi bi-info-circle me-1"></i>Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_user_page === 'profile-page.php') ? 'active fw-semibold' : ''; ?>" href="profile-page.php"><i class="bi bi-person-circle me-1"></i>Profile</a>
                    </li>
                    <li class="nav-item ms-md-2">
                        <form method="post" action="logout.php" onsubmit="return window.confirm('Are you sure you want to log out?');">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-outline-light btn-sm fw-semibold px-3 py-1 w-100">Log Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
