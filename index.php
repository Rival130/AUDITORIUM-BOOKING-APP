<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Auditorium Booking</title>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include 'header.php'; ?>

    <main class="flex-grow-1">
        <section class="hero-banner text-white text-center py-5">
            <div class="container py-md-4">
                <span class="badge rounded-pill bg-light bg-opacity-25 border border-light border-opacity-25 px-3 py-2 mb-3 text-uppercase fw-medium">
                    FECT &bull; Engineering &amp; Technology
                </span>
                <h1 class="display-5 fw-bold mb-2">FECT's Auditorium</h1>
                <p class="lead text-white-75 mx-auto mb-4" style="max-width: 38rem;">
                    Booking System &mdash; Check upcoming confirmed events or sign in to reserve the auditorium.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="admin/index.php" class="btn btn-light btn-lg fw-semibold text-primary px-4">Book Auditorium</a>
                    <a href="#upcoming-events" class="btn btn-outline-light btn-lg px-4">View Schedule</a>
                </div>
            </div>
        </section>

        <section id="upcoming-events" class="container py-5">
            <div class="text-center mx-auto mb-4" style="max-width: 40rem;">
                <h2 class="h3 fw-bold mb-1">Upcoming Confirmed Events</h2>
                <p class="text-body-secondary mb-0">Bemvindu mai Website ba FECT Auditorium Booking</p>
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
                ?>

                <div class="col" id="card-<?php echo $no; ?>">
                    <article class="card h-100 border-0 shadow-sm rounded-4 event-card">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary align-self-start mb-3 px-3 py-2">
                                Confirmed Event
                            </span>
                            <h3 class="h5 card-title fw-bold mb-3"><?php echo htmlspecialchars($data['title']); ?></h3>
                            <div class="small text-body-secondary mb-2">
                                <div><strong class="text-body">Data:</strong> <?php echo htmlspecialchars($data['date']); ?></div>
                                <div><strong class="text-body">Time:</strong> <?php echo htmlspecialchars($data['start']); ?> &ndash; <?php echo htmlspecialchars($data['end']); ?></div>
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
            <div class="alert alert-light border text-center py-5 rounded-4 mx-auto mt-3" style="max-width: 36rem;">
                <h3 class="h5 fw-bold mb-2">No Upcoming Events</h3>
                <p class="text-body-secondary mb-0">There are currently no confirmed events scheduled. Log in to submit a new auditorium booking request.</p>
            </div>
            <?php } ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="accordion.js"></script>
</body>

</html>
