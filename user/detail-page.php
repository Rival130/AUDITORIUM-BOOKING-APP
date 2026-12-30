<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

<body class="d-flex flex-column min-vh-100">
    <?php
        include 'navbar.php';
    ?>
    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="h4 fw-bold text-center mb-3">History</h1>
                            <div class="alert alert-light border-start border-4 border-primary text-body-secondary mb-4">
                                Auditorium FECT inagura iha tinan 2020, fulan Janeiro, nu'udar suporta ida husi povu Japaun liu kooperasaun ho Ajensia JICA.
                            </div>
                            
                            <h2 class="h4 fw-bold text-center mb-3">Details</h2>

                            <?php
                                $qry = mysqli_query($konek, "SELECT * FROM detail");
                                $data = mysqli_fetch_assoc($qry);
                            ?>

                            <div class="table-responsive mb-4">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr class="border-bottom">
                                            <th scope="row" class="text-body fw-semibold" style="width: 35%;">Name</th>
                                            <td class="text-body-secondary" style="width: 1rem;">:</td>
                                            <td class="text-body-secondary" name='username'><?php echo htmlspecialchars($data["name"]); ?></td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row" class="text-body fw-semibold">Location</th>
                                            <td class="text-body-secondary">:</td>
                                            <td class="text-body-secondary" name='location'><?php echo htmlspecialchars($data["location"]); ?></td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row" class="text-body fw-semibold">Capacity</th>
                                            <td class="text-body-secondary">:</td>
                                            <td class="text-body-secondary" name='capacity'><?php echo htmlspecialchars($data["capacity"])." Pessoas"; ?></td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row" class="text-body fw-semibold">Days Opened</th>
                                            <td class="text-body-secondary">:</td>
                                            <td class="text-body-secondary" name='days_opened'><?php echo htmlspecialchars($data["days_opened"]); ?></td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th scope="row" class="text-body fw-semibold">Open</th>
                                            <td class="text-body-secondary">:</td>
                                            <td class="text-body-secondary" name='open'><?php echo htmlspecialchars($data["open"]); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="text-body fw-semibold">Close</th>
                                            <td class="text-body-secondary">:</td>
                                            <td class="text-body-secondary" name='close'><?php echo htmlspecialchars($data["close"]); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <a href="booking-page.php" class="btn btn-primary w-100 py-2 fw-semibold">Book Now</a>

                            <div class="text-center mt-3">
                                <a href="home.php" class="btn btn-link text-decoration-none text-body-secondary fw-semibold">Fila</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
        <div class="container">
            <p class="mb-0">&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php" class="text-white fw-semibold text-decoration-none">Log Out</a></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
