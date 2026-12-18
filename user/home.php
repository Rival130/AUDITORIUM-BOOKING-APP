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
    </section>

        <section class="container">
            <div class="slider-wrapper">
                <div class="slider">

                <?php
                    $no=1;
                    $today = date('Y-m-d');
                    $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where status='accept' and id_event order by date");
                    while ($data = mysqli_fetch_assoc($qry)) {
                        if ($data['date'] >= $today) {
                ?>

                    <div id="card-<?php echo $no; ?>">
                        <div class="card-content">
                            <div class="data">
                                <div class="title"><h4><?php echo $data['title']; ?></h4></div>
                                <div class="desc">
                                    <p>Data: <?php echo $data['date']; ?></p>
                                    <p>Start at: <?php echo $data['start']; ?></p>
                                    <p>End at: <?php echo $data['end']; ?></p>
                                    <p>Description: <?php echo $data['desk']; ?></p>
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
                
                <div class="slider-nav">
                    <a href="#card-1"></a>
                    <a href="#card-2"></a>
                </div>
            </div>

            <div class="booking-button">
                <button><a href="booking-page.php"><h5>Book Now!</h5></a></button>
            </div>
        </section>

    <section class="main">
        <div class="card">
            <div class="card-content">
                <img src="../img/logofect.png" alt="....">
                <div class="data">
                    <div class="title"><h4>Profile</h4></div>
                    <div class="desc">Hare'e ita bo'ot nia profile.</div>
                </div>
            </div>
            <div class="floating-button">
                <button><a href="profile-page.php"><h5>Perfil</h5></a></button>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <img src="../img/logofect.png" alt="....">
                <div class="data">
                    <div class="title"><h4>About Auditorium</h4></div>
                    <div class="desc">Hare'e Detallu kona-ba Auditorium.</div>
                </div>
            </div>
            <div class="floating-button">
                <button><a href="detail-page.php"><h5>Detail</h5></a></button>
            </div>
        </div>        
    </section>

    <footer class="footer">
        <a href="logout.php" style="color: white; text-decoration: none;">Log Out</a>
    </footer>
</body>
</html>