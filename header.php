<?php include 'koneksaun.php'; ?>

<header class="site-header">
    <nav class="navbar" aria-label="Main navigation">
        <a href="index.php" class="brand">
            <img src="img/logobooking.png" alt="FECT Auditorium Logo">
            <span>FECT Auditorium</span>
        </a>

        <button type="button" class="toggle-button" aria-label="Toggle navigation menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <div class="links">
            <ul>
                <li><a href="index.php" class="nav-active">Home</a></li>
                <li><a href="admin/index.php" class="nav-cta">Log In</a></li>
            </ul>
        </div>
    </nav>
</header>
