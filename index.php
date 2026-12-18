<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link rel='stylesheet' href='style.css'>
    <title>Auditorium Booking</title>
</head>

<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="header">
            <h1>FECT's Auditorium</h1>
            <p>Booking System</p>
        </section>
    </main>

    <section class="home container">
        <p>Bemvindu mai Website ba FECT Auditorium Booking</p>
            <!-- <div class="slider-wrapper">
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
            </div> -->

            <div class="grid">

                    <?php
                        $no=1;
                        $today = date('Y-m-d');
                        $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where status='accept' and id_event order by date");
                        while ($data = mysqli_fetch_assoc($qry)) {
                            if ($data['date'] >= $today) {
                    ?>

                    <div class="grid-card" id="card-<?php echo $no; ?>">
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

    </section>

    <?php include 'footer.php'; ?>
    
</body>

</html>