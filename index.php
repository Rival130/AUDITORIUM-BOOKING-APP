<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FECT Auditorium Booking System - view upcoming confirmed events and reserve the auditorium.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern.css">
    <title>Auditorium Booking</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once 'koneksaun.php'; ?>
    <?php /** @var mysqli $konek */ ?>
    <?php include 'header.php'; ?>

    <main class="flex-grow-1">
        <section class="hero-banner text-white text-center">
            <div class="container">
                <span class="badge rounded-pill hero-badge px-3 py-2 mb-4 text-uppercase fw-medium fade-up">
                    <i class="bi bi-cpu me-1"></i>FECT &bull; Engineering &amp; Technology
                </span>
                <h1 class="fw-bold mb-3 fade-up">A space for ideas to take shape.</h1>
                <p class="lead text-white-75 mx-auto mb-4 fade-up" style="max-width: 38rem;">
                    Discover what’s happening at the FECT Auditorium, or sign in to plan your next event.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3 fade-up">
                    <a href="admin/index.php" class="btn btn-light btn-lg rounded-pill fw-semibold text-primary px-4 btn-hero">
                        <i class="bi bi-calendar-plus me-2"></i>Book the auditorium
                    </a>
                    <a href="#upcoming-events" class="btn btn-outline-light btn-lg rounded-pill px-4 btn-hero">
                        <i class="bi bi-arrow-down-circle me-2"></i>Explore the schedule
                    </a>
                </div>
            </div>
        </section>

        <section id="upcoming-events" class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 40rem;">
                <div class="section-kicker mb-2">What's on</div>
                <h2 class="fw-bold mb-2">Upcoming events</h2>
                <p class="text-body-secondary mb-0">Explore confirmed events taking place at the FECT Auditorium.</p>
            </div>

            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3">
                <?php
                    $no = 1;
                    $today = date('Y-m-d');
                    $hasEvents = false;
                    $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where status='accept' and id_event order by date");
                    while ($data = mysqli_fetch_assoc($qry)) {
                        if ($data['date'] >= $today) {
                            $hasEvents = true;
                            $ts = strtotime($data['date']);
                ?>

                <div class="col" id="card-<?php echo $no; ?>">
                    <article class="card h-100 rounded-4 shadow-sm event-card">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="date-chip" aria-hidden="true">
                                    <div class="month"><?php echo date('M', $ts); ?></div>
                                    <div class="day"><?php echo date('d', $ts); ?></div>
                                </div>
                                <div class="min-w-0">
                                    <span class="small fw-semibold text-success d-inline-flex align-items-center gap-2 mb-1">
                                        <span class="status-dot"></span>Confirmed
                                    </span>
                                    <h3 class="h5 card-title fw-bold mb-0"><?php echo htmlspecialchars($data['title']); ?></h3>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="time-pill">
                                    <i class="bi bi-calendar3"></i>
                                    <time datetime="<?php echo htmlspecialchars($data['date']); ?>"><?php echo date('d M Y', $ts); ?></time>
                                </span>
                                <span class="time-pill">
                                    <i class="bi bi-clock"></i>
                                    <?php echo htmlspecialchars($data['start']); ?> &ndash; <?php echo htmlspecialchars($data['end']); ?>
                                </span>
                            </div>

                            <p class="card-text text-body-secondary small border-top pt-3 mt-auto mb-0">
                                <?php echo htmlspecialchars($data['desk']); ?>
                            </p>
                        </div>
                    </article>
                </div>

                <?php
                            $no++;
                        }
                    }
                ?>
            </div>

            <?php if (!$hasEvents) { ?>
            <div class="empty-state text-center py-5 px-3 rounded-4 mx-auto mt-3" style="max-width: 36rem;">
                <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                <h3 class="h5 fw-bold mb-2">No events scheduled just yet</h3>
                <p class="text-body-secondary mb-3">There are no upcoming confirmed events. Sign in to submit an auditorium booking request.</p>
                <a href="admin/index.php" class="btn btn-primary rounded-pill px-4">Request a booking</a>
            </div>
            <?php } ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="accordion.js"></script>
</body>

</html>