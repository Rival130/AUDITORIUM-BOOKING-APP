<?php require_once 'koneksaun.php'; ?>

<header class="sticky-top">
    <nav class="navbar navbar-expand-md navbar-dark site-navbar" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
                <img src="img/logobooking.png" alt="FECT Auditorium Logo" class="brand-logo bg-white p-1">
                <span class="brand-copy"><span>FECT</span><small>Auditorium Booking</small></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-md-center gap-2 pt-3 pt-md-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium" aria-current="page" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="index.php#upcoming-events">
                            <i class="bi bi-calendar-event me-1"></i>Schedule
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="index.php#how-it-works">
                            <i class="bi bi-grid me-1"></i>How it works
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="index.php#announcements">
                            <i class="bi bi-megaphone me-1"></i>Announcements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn nav-login fw-semibold px-4 w-100" href="admin/index.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>