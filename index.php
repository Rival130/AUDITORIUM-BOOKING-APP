<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Igreja de Motael</title>
</head>

<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="header">
            <h1>Sistema Jestaun Paroquia St. Atonio de Padua</h1>
            <p>Ida ne'e maka Sistema simples ne'ebe kria nu'udar Projetu Base de Dados II</p>
        </section>

        <!-- <section class="about">
            <h2>Kona-ba Ami</h2>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quis in tempore amet quia reprehenderit vero,
                explicabo saepe voluptate quas culpa?</p>
            <div class="foto-grid">
                <div class="grid-item">
                    <img src="img/alt.jpg" alt="">
                    <h3>Alvarino</h3>
                    <p>NRE: 20200204003</p>
                </div>
                <div class="grid-item">
                    <img src="img/alt.jpg" alt="">
                    <h3>Olgita</h3>
                    <p>NRE: 20200204067</p>
                </div>
                <div class="grid-item">
                    <img src="img/alt.jpg" alt="">
                    <h3>Pedro</h3>
                    <p>NRE: 20200204070</p>
                </div>
                <div class="grid-item">
                    <img src="img/alt.jpg" alt="">
                    <h3>Tito</h3>
                    <p>NRE: 20200204079</p>
                </div>
            </div>
        </section> -->
    </main>
    <section>
        <!-- News Posts -->
        <div class="col-lg-8">
            <div class="news_posts">

                <!-- News Post -->


                <?php
                $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                while ($data = mysqli_fetch_assoc($qry)) {
                ?>

                    <div class="news_post">
                        <div class="news_image">
                            <img src="img/blog/<?php echo $data['figura']; ?>" alt="">
                            <div class="news_date d-flex flex-column align-items-center justify-content-center">
                                <div class="news_day">Avizu sira</div>
                                <br>
                                <br>
                                <div class="news_month"><?php echo $data['data_publika']; ?></div>
                            </div>
                        </div>
                        <div class="news_body">
                            <div class="news_title"><a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></div>
                            <div class="news_info">
                                <ul>
                                    <li class="news_author"><span>Publika husi: </span><a href="#"> <?php echo $data['user']; ?></a></li>
                                </ul>
                            </div>
                            <div class="button about_button">
                                <a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>">Detallu</a>
                            </div>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
        <br>
        <br>
        <br>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sidebar">

                <!-- Search -->
                <!-- <div class="sidebar_search">
                    <form action="#" id="sidebar_search_form" class="sidebar_search_form">
                        <input type="text" class="search_input" placeholder="Search" required="required">
                        <button class="search_button"><img src="images/search.png" alt=""></button>
                    </form>
                </div> -->

                <!-- Categories -->
                <div class="sidebar_categories sidebar_section">
                    <div class="sidebar_section_title">
                        <div class="sidebar_title">LISTA AVIZU SIRA</div>
                    </div>
                    <ul>
                        <?php
                        $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                        while ($data = mysqli_fetch_assoc($qry)) {
                        ?>
                            <li><a href="index.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- Archives -->
            </div>
        </div>

    </section>

    <?php include 'footer.php'; ?>
</body>

</html>