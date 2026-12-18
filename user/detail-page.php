<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

    <body>
    <?php
        include 'navbar.php';
    ?>
        <section class="main">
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
                        <td name='username'><?php echo $data["name"]; ?></td>
                    </tr>
                    <tr>
                        <td>Location</td>
                        <td>:</td>
                        <td name='location'><?php echo $data["location"]; ?></td>
                    </tr>
                    <tr>
                        <td>Capacity</td>
                        <td>:</td>
                        <td name='capacity'><?php echo $data["capacity"]." Pessoas"; ?></td>
                    </tr>
                    <tr>
                        <td>Days Opened</td>
                        <td>:</td>
                        <td name='days_opened'><?php echo $data["days_opened"]; ?></td>
                    </tr>
                    <tr>
                        <td>Open</td>
                        <td>:</td>
                        <td name='open'><?php echo $data["open"]; ?></td>
                    </tr>
                    <tr>
                        <td>Close</td>
                        <td>:</td>
                        <td name='close'><?php echo $data["close"]; ?></td>
                    </tr>
                </table>
            </section>


            <?php
            ?>
            
            <form class="profile">
                <div class="buttons">
                    <button><a href="booking-page.php">Book Now</a></button>
                </div>
            </form>

            <div class="back">
                <a href="home.php" style="text-decoration: none;">Fila</a>
            </div>
        </section>
    </body>
</html>