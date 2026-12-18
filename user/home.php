<?php
    include 'head.php';
    require '../koneksaun.php';
?>

<body>
    <?php
        include 'navbar.php';
    ?>
    
    <section class="header">
        <h3>BEMVINDU MAI APLIKASAUN BOOKING AUDITORIUM FECT</h3>
        <p>View upcoming confirmed auditorium events or submit a new booking request.</p>
    </section>

    <main class="page-body">
        <section class="container">
            <h2 class="section-title">Upcoming Confirmed Events</h2>
            <div class="slider-wrapper">
                <div class="slider">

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
                        <div class="card-content">
                            <span class="event-badge">Confirmed</span>
                            <div class="data">
                                <div class="title"><h4><?php echo htmlspecialchars($data['title']); ?></h4></div>
                                <div class="desc">
                                    <p><strong>Data:</strong> <?php echo htmlspecialchars($data['date']); ?></p>
                                    <p><strong>Start at:</strong> <?php echo htmlspecialchars($data['start']); ?> &ndash; <strong>End at:</strong> <?php echo htmlspecialchars($data['end']); ?></p>
                                    <p><strong>Description:</strong> <?php echo htmlspecialchars($data['desk']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php 
                    $no++;
                        }
                }
                ?>

                </div>

                <?php if (!$hasEvents) { ?>
                <div class="empty-state">
                    <p>No upcoming confirmed events scheduled yet. Click "Book Now!" below to reserve the auditorium.</p>
                </div>
                <?php } ?>
            </div>

            <div class="booking-button">
                <a href="booking-page.php" class="btn">Book Now!</a>
            </div>
        </section>

        <section class="main">
            <div class="cards-grid">
                <div class="card">
                    <div class="card-content">
                        <img src="../img/logofect.png" alt="Profile">
                        <div class="data">
                            <div class="title"><h4>Profile</h4></div>
                            <div class="desc">Hare'e ita bo'ot nia profile.</div>
                        </div>
                    </div>
                    <div class="floating-button">
                        <a href="profile-page.php" class="btn">Perfil</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <img src="../img/logofect.png" alt="About Auditorium">
                        <div class="data">
                            <div class="title"><h4>About Auditorium</h4></div>
                            <div class="desc">Hare'e Detallu kona-ba Auditorium.</div>
                        </div>
                    </div>
                    <div class="floating-button">
                        <a href="detail-page.php" class="btn">Detail</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php">Log Out</a></p>
    </footer>
</body>
</html>
