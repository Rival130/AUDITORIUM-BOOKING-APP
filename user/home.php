<?php
require_once __DIR__ . '/../security.php';
app_require_user();
require_once __DIR__ . '/../koneksaun.php';

$events = [];
$venueLocation = 'FECT Auditorium';
$eventLoadError = false;
try {
    $venueResult = $konek->query('SELECT location FROM detail LIMIT 1');
    $venue = $venueResult->fetch_assoc();
    if ($venue && trim((string)$venue['location']) !== '') {
        $venueLocation = (string)$venue['location'];
    }
    $statement = $konek->prepare(
        "SELECT id_event, title, date, start, end, desk
         FROM book
         WHERE status = 'accept' AND date >= CURRENT_DATE
         ORDER BY date ASC, start ASC, id_event ASC
         LIMIT 6"
    );
    $statement->execute();
    $result = $statement->get_result();
    while ($event = $result->fetch_assoc()) {
        $events[] = $event;
    }
    $statement->close();
} catch (mysqli_sql_exception $exception) {
    error_log('Unable to load public events on user dashboard: ' . $exception->getMessage());
    $eventLoadError = true;
}

include 'head.php';
?>

<body class="d-flex flex-column min-vh-100">
    <?php
        include 'navbar.php';
    ?>
    
    <section class="hero-banner hero-dashboard text-white">
        <div class="container py-md-3">
            <span class="badge rounded-pill hero-badge px-3 py-2 mb-3 text-uppercase fw-medium">
                <i class="bi bi-stars me-1"></i>FECT Auditorium
            </span>
            <h1 class="fw-bold mb-3">Make room for your next big idea.</h1>
            <p class="text-white-75 hero-copy mb-4">
                Plan an event in a space built for learning, collaboration, and bringing people together.
            </p>
            <div class="d-flex flex-wrap gap-3 hero-actions">
                <a href="booking-page.php" class="btn btn-light btn-lg rounded-pill fw-semibold text-primary px-4 btn-hero">
                    <i class="bi bi-calendar-plus me-2"></i>Request a booking
                </a>
                <a href="#upcoming-events" class="btn btn-outline-light btn-lg rounded-pill px-4 btn-hero">
                    <i class="bi bi-calendar3 me-2"></i>View events
                </a>
            </div>
        </div>
    </section>

    <main class="flex-grow-1">
        <section id="upcoming-events" class="container py-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <div class="section-kicker mb-2">On the calendar</div>
                    <h2 class="h3 fw-bold mb-1">Upcoming events</h2>
                    <p class="text-body-secondary mb-0">See what’s happening at the auditorium.</p>
                </div>
                <a href="booking-page.php" class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-plus-lg me-2"></i>New booking
                </a>
            </div>

            <?php if ($eventLoadError) { ?>
                <div class="alert alert-warning" role="status">Upcoming events are temporarily unavailable.</div>
            <?php } elseif ($events === []) { ?>
                <div class="empty-state text-center py-5 px-3 rounded-4 mx-auto mt-3" style="max-width: 36rem;">
                    <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                    <h3 class="h5 fw-bold mb-2">Your schedule is clear</h3>
                    <p class="text-body-secondary mb-3">There are no confirmed events coming up. Start planning your next event today.</p>
                    <a href="booking-page.php" class="btn btn-primary rounded-pill px-4">Request a booking</a>
                </div>
            <?php } else { ?>
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3">
                <?php foreach ($events as $event) { $timestamp = strtotime($event['date']); ?>
                <div class="col">
                    <article class="card h-100 rounded-4 event-card">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="date-chip" aria-hidden="true">
                                    <div class="month"><?php echo date('M', $timestamp); ?></div>
                                    <div class="day"><?php echo date('d', $timestamp); ?></div>
                                </div>
                                <div class="min-w-0">
                                    <span class="small fw-semibold text-success d-inline-flex align-items-center gap-2 mb-1">
                                        <span class="status-dot"></span>Confirmed
                                    </span>
                                    <h3 class="h5 card-title fw-bold mb-0"><a href="../event.php?id=<?php echo (int)$event['id_event']; ?>"><?php echo htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="time-pill">
                                    <i class="bi bi-calendar3"></i>
                                    <time datetime="<?php echo htmlspecialchars($event['date'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo date('d M Y', $timestamp); ?></time>
                                </span>
                                <span class="time-pill">
                                    <i class="bi bi-clock"></i>
                                    <?php echo htmlspecialchars(substr($event['start'], 0, 5), ENT_QUOTES, 'UTF-8'); ?> &ndash; <?php echo htmlspecialchars(substr($event['end'], 0, 5), ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>
                            <p class="card-text text-body-secondary small border-top pt-3 mb-2">
                                <?php echo htmlspecialchars($event['desk'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <p class="small fw-bold mt-auto"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($venueLocation, ENT_QUOTES, 'UTF-8'); ?></p>
                            <a class="text-link" href="../event.php?id=<?php echo (int)$event['id_event']; ?>">Event details <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <?php } ?>
            </div>
            <?php } ?>

        </section>

        <?php include 'show.php'; ?>

        <section class="container pb-5">
            <div class="row g-4 row-cols-1 row-cols-md-2">
                <div class="col">
                    <div class="card h-100 rounded-4 dashboard-link-card">
                        <div class="card-body p-4 d-flex align-items-center gap-3">
                            <div class="dashboard-link-icon"><i class="bi bi-person-circle"></i></div>
                            <div class="flex-grow-1">
                                <h3 class="h5 fw-bold mb-1">Your profile</h3>
                                <p class="text-body-secondary small mb-0">Manage your account details.</p>
                            </div>
                            <a href="profile-page.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">View</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 rounded-4 dashboard-link-card">
                        <div class="card-body p-4 d-flex align-items-center gap-3">
                            <div class="dashboard-link-icon"><i class="bi bi-buildings"></i></div>
                            <div class="flex-grow-1">
                                <h3 class="h5 fw-bold mb-1">About the auditorium</h3>
                                <p class="text-body-secondary small mb-0">Explore facilities and venue details.</p>
                            </div>
                            <a href="detail-page.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer text-white-50 text-center py-3 mt-auto small">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> FECT Auditorium Booking</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
