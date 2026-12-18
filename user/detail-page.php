<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

<body>
    <?php
        include 'navbar.php';
    ?>
    <main class="page-body">
        <section class="main">
            <div class="content-card">
                <h3 class="profile-h3">History</h3>
                <p class="history">Auditorium FECT inagura iha tinan 2020, fulan Janeiro, nu'udar suporta ida husi povu Japaun liu kooperasaun ho Ajensia JICA.</p>
                
                <h3 class="profile-h3">Details</h3>

                <?php
                    $qry = mysqli_query($konek, "SELECT * FROM detail");
                    $data = mysqli_fetch_assoc($qry);
                ?>

                <section class="detail">
                    <table class="detail-table" border="0">
                        <tr>
                            <td>Name</td>
                            <td>:</td>
                            <td name='username'><?php echo htmlspecialchars($data["name"]); ?></td>
                        </tr>
                        <tr>
                            <td>Location</td>
                            <td>:</td>
                            <td name='location'><?php echo htmlspecialchars($data["location"]); ?></td>
                        </tr>
                        <tr>
                            <td>Capacity</td>
                            <td>:</td>
                            <td name='capacity'><?php echo htmlspecialchars($data["capacity"])." Pessoas"; ?></td>
                        </tr>
                        <tr>
                            <td>Days Opened</td>
                            <td>:</td>
                            <td name='days_opened'><?php echo htmlspecialchars($data["days_opened"]); ?></td>
                        </tr>
                        <tr>
                            <td>Open</td>
                            <td>:</td>
                            <td name='open'><?php echo htmlspecialchars($data["open"]); ?></td>
                        </tr>
                        <tr>
                            <td>Close</td>
                            <td>:</td>
                            <td name='close'><?php echo htmlspecialchars($data["close"]); ?></td>
                        </tr>
                    </table>
                </section>

                <div class="profile">
                    <div class="buttons">
                        <a href="booking-page.php" class="btn" style="width: 100%;">Book Now</a>
                    </div>
                </div>

                <div class="back">
                    <a href="home.php">Fila</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php">Log Out</a></p>
    </footer>
</body>
</html>
