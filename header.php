<?php include 'koneksaun.php'; ?>

<header class="sticky-top">
    <nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
                <img src="img/logobooking.png" alt="FECT Auditorium Logo" height="36" class="bg-white rounded p-1">
                <span>FECT Auditorium</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-md-center gap-2 pt-2 pt-md-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm fw-semibold px-3 py-2 text-primary w-100" href="admin/index.php">Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
