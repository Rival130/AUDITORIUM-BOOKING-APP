<?php
    include 'head.php';
    require '../koneksaun.php';
?>

<body class="d-flex flex-column min-vh-100">
    <?php
        include 'navbar.php';
    ?>
    
    <section class="hero-banner text-white text-center py-5">
        <div class="container py-md-3">
            <h1 class="h2 fw-bold mb-2">BEMVINDU MAI APLIKASAUN BOOKING AUDITORIUM FECT</h1>
            <p class="text-white-75 mb-0 mx-auto" style="max-width: 38rem;">
                View upcoming confirmed auditorium events or submit a new booking request.
            </p>
        </div>
    </section>

    <main class="flex-grow-1">
        <section class="container py-4 py-md-5">
            <h2 class="h4 fw-bold text-center mb-4">Upcoming Confirmed Events</h2>

            <div class="user-slider mb-4">
                <?php
                    $no = 1;
                    $today = date('Y-m-d');
                    $hasEvents = false;
                    $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where status='accept' and id_event order by date");
                    while ($data = mysqli_fetch_assoc($qry)) {
                        if ($data['date'] >= $today) {
                            $hasEvents = true;
                ?>

                <div id="card-<?php echo $no; ?>">
                    <article class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary align-self-start mb-2 px-3 py-1">Confirmed</span>
                            <h3 class="h5 card-title fw-bold mb-2"><?php echo htmlspecialchars($data['title']); ?></h3>
                            <div class="small text-body-secondary mb-2">
                                <div><strong class="text-body">Data:</strong> <?php echo htmlspecialchars($data['date']); ?></div>
                                <div><strong class="text-body">Start at:</strong> <?php echo htmlspecialchars($data['start']); ?> &ndash; <strong class="text-body">End at:</strong> <?php echo htmlspecialchars($data['end']); ?></div>
                            </div>
                            <p class="card-text text-body-secondary small border-top pt-2 mt-auto mb-0">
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
            <div class="alert alert-light border text-center py-4 rounded-4 mb-4">
                <p class="text-body-secondary mb-0">No upcoming confirmed events scheduled yet. Click "Book Now!" below to reserve the auditorium.</p>
            </div>
            <?php } ?>

            <div class="text-center">
                <a href="booking-page.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-semibold shadow-sm">Book Now!</a>
            </div>
        </section>

        <section class="container pb-5">
            <div class="row g-4 row-cols-1 row-cols-md-2">
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <img src="../img/logofect.png" alt="Profile" width="56" height="56" class="bg-primary bg-opacity-10 rounded-3 p-2 object-fit-contain flex-shrink-0">
                                <div>
                                    <h3 class="h5 fw-bold mb-1">Profile</h3>
                                    <p class="text-body-secondary small mb-0">Hare'e ita bo'ot nia profile.</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <a href="profile-page.php" class="btn btn-primary btn-sm px-4 fw-semibold">Perfil</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <img src="../img/logofect.png" alt="About Auditorium" width="56" height="56" class="bg-primary bg-opacity-10 rounded-3 p-2 object-fit-contain flex-shrink-0">
                                <div>
                                    <h3 class="h5 fw-bold mb-1">About Auditorium</h3>
                                    <p class="text-body-secondary small mb-0">Hare'e Detallu kona-ba Auditorium.</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <a href="detail-page.php" class="btn btn-primary btn-sm px-4 fw-semibold">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
        <div class="container">
            <p class="mb-0">&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php" class="text-white fw-semibold text-decoration-none">Log Out</a></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
