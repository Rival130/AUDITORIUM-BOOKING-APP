<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FECT Auditorium Booking System - view upcoming confirmed events and reserve the auditorium.">
    <link rel="icon" type="image/png" href="img/logofect.png?v=20261230-fect">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern.css?v=20261228-responsive">
    <title>Auditorium Booking</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once 'koneksaun.php'; ?>
    <?php /** @var mysqli $konek */ ?>
    <?php include 'header.php'; ?>

    <main class="flex-grow-1">
        <section class="home-hero" aria-labelledby="home-title">
            <div class="hero-copy-panel">
                <div class="hero-kicker fade-up"><span>FECT</span> / Auditorium booking</div>
                <h1 id="home-title" class="fade-up">Book your<br>space. <em>Make</em><br>it happen.</h1>
                <p class="hero-lead fade-up">Reserve a university venue built for seminars, workshops, ceremonies, and ideas that bring people together.</p>
                <div class="hero-actions fade-up">
                    <a href="#about-auditorium" class="btn btn-primary btn-lg">
                        Explore auditorium <i class="bi bi-arrow-down-right"></i>
                    </a>
                    <a href="admin/index.php" class="btn btn-outline-light btn-lg">
                        Login to book <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>
            <div class="hero-image-panel" role="img" aria-label="FECT auditorium interior">
                <div class="hero-image-label">
                    <span>Campus venue</span>
                    <strong>FECT  /  01</strong>
                </div>
                <div class="hero-availability"><span></span> Booking available</div>
                <div class="hero-sticker" aria-hidden="true"><i class="bi bi-calendar2-check"></i></div>
            </div>
        </section>

        <section id="about-auditorium" class="auditorium-intro">
            <div class="container">
                <div class="intro-grid">
                    <div class="intro-heading">
                        <span class="section-index">01 / INTRO</span>
                        <h2>Welcome to FECT Auditorium.</h2>
                    </div>
                    <div class="intro-copy">
                        <p class="intro-lead">A dedicated place for learning, collaboration, and campus life.</p>
                        <p>FECT's Auditorium Booking System helps organizers submit requests, track schedules, and keep every event coordinated in one clear place.</p>
                        <a href="#how-it-works" class="text-link">See how booking works <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="feature-strip" aria-label="Auditorium highlights">
            <div class="container">
                <div class="feature-grid">
                    <article class="feature-card feature-yellow">
                        <div class="feature-icon"><i class="bi bi-calendar2-plus"></i></div>
                        <span class="feature-number">01</span>
                        <h3>Easy Booking</h3>
                        <p>Send a reservation request with event, date, time, and organizer details.</p>
                    </article>
                    <article class="feature-card feature-blue">
                        <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                        <span class="feature-number">02</span>
                        <h3>Smart Scheduling</h3>
                        <p>Review confirmed bookings and keep the auditorium calendar organized.</p>
                    </article>
                    <article class="feature-card feature-orange">
                        <div class="feature-icon"><i class="bi bi-people"></i></div>
                        <span class="feature-number">03</span>
                        <h3>Organized Events</h3>
                        <p>Support academic seminars, workshops, ceremonies, and institutional events.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="booking-process">
            <div class="container">
                <div class="process-header">
                    <div>
                        <span class="section-index">02 / PROCESS</span>
                        <h2>From idea to confirmed event.</h2>
                    </div>
                    <p>Three clear steps. One organized process.</p>
                </div>
                <div class="process-grid">
                    <article>
                        <span class="process-number">01</span>
                        <i class="bi bi-person-badge"></i>
                        <h3>Sign in</h3>
                        <p>Log in with your registered account to start a booking request.</p>
                    </article>
                    <article>
                        <span class="process-number">02</span>
                        <i class="bi bi-pencil-square"></i>
                        <h3>Submit details</h3>
                        <p>Choose the date and time, then describe the event and organizers.</p>
                    </article>
                    <article>
                        <span class="process-number">03</span>
                        <i class="bi bi-check2-square"></i>
                        <h3>Get confirmed</h3>
                        <p>The administrator reviews the request and updates its status.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="upcoming-events" class="schedule-section">
            <div class="container">
                <div class="schedule-header">
                    <div>
                        <span class="section-index">03 / CALENDAR</span>
                        <h2>Upcoming events</h2>
                    </div>
                    <span class="schedule-count"><i class="bi bi-calendar3"></i> Live schedule</span>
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
                        <article class="card h-100 event-card">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="date-chip" aria-hidden="true">
                                        <div class="month"><?php echo date('M', $ts); ?></div>
                                        <div class="day"><?php echo date('d', $ts); ?></div>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="event-confirmed"><span class="status-dot"></span>Confirmed</span>
                                        <h3 class="h5 card-title fw-bold mb-0"><?php echo htmlspecialchars($data['title']); ?></h3>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="time-pill"><i class="bi bi-calendar3"></i><time datetime="<?php echo htmlspecialchars($data['date']); ?>"><?php echo date('d M Y', $ts); ?></time></span>
                                    <span class="time-pill"><i class="bi bi-clock"></i><?php echo htmlspecialchars($data['start']); ?> &ndash; <?php echo htmlspecialchars($data['end']); ?></span>
                                </div>
                                <p class="card-text small border-top pt-3 mt-auto mb-0"><?php echo htmlspecialchars($data['desk']); ?></p>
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
                <div class="empty-state text-center py-5 px-3 mx-auto mt-3">
                    <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                    <h3 class="h5 fw-bold mb-2">No events scheduled just yet</h3>
                    <p class="mb-3">There are no upcoming confirmed events. Sign in to submit an auditorium booking request.</p>
                    <a href="admin/index.php" class="btn btn-primary px-4">Request a booking</a>
                </div>
                <?php } ?>
            </div>
        </section>

        <section class="home-cta">
            <div class="container">
                <div class="cta-panel">
                    <div>
                        <span>Ready when you are</span>
                        <h2>Bring your next event to life.</h2>
                    </div>
                    <a href="admin/index.php" class="btn btn-dark btn-lg">Login to book <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="accordion.js"></script>
</body>

</html>