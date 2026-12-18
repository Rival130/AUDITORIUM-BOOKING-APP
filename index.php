<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Auditorium Booking</title>
</head>

<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="header">
            <span class="hero-badge">FECT &bull; Engineering &amp; Technology</span>
            <h1>FECT's Auditorium</h1>
            <p>Booking System &mdash; Check upcoming confirmed events or sign in to reserve the auditorium.</p>
            <div class="hero-actions">
                <a href="admin/index.php" class="btn btn-hero">Book Auditorium</a>
                <a href="#upcoming-events" class="btn" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.35);">View Schedule</a>
            </div>
        </section>

        <section id="upcoming-events" class="home container">
            <div class="section-header">
                <h2>Upcoming Confirmed Events</h2>
                <p>Bemvindu mai Website ba FECT Auditorium Booking</p>
            </div>

            <div class="grid">
                <?php
                    $no = 1;
                    $today = date('Y-m-d');
                    $hasEvents = false;
                    $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where status='accept' and id_event order by date");
                    while ($data = mysqli_fetch_assoc($qry)) {
                        if ($data['date'] >= $today) {
                            $hasEvents = true;
                ?>

                <article class="grid-card" id="card-<?php echo $no; ?>">
                    <div class="card-content">
                        <span class="event-badge">Confirmed Event</span>
                        <div class="title">
                            <h4><?php echo htmlspecialchars($data['title']); ?></h4>
                        </div>
                        <div class="desc">
                            <p class="event-meta"><strong>Date:</strong> <?php echo htmlspecialchars($data['date']); ?></p>
                            <p class="event-meta"><strong>Time:</strong> <?php echo htmlspecialchars($data['start']); ?> &ndash; <?php echo htmlspecialchars($data['end']); ?></p>
                            <p class="event-desc"><?php echo htmlspecialchars($data['desk']); ?></p>
                        </div>
                    </div>
                </article>

                <?php
                            $no++;
                        }
                    }
                ?>
            </div>

            <?php if (!$hasEvents) { ?>
            <div class="empty-state">
                <h3>No Upcoming Events</h3>
                <p>There are currently no confirmed events scheduled. Log in to submit a new auditorium booking request.</p>
            </div>
            <?php } ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="main.js"></script>
    <script src="accordion.js"></script>
</body>

</html>
