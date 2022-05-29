<?php include 'header.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles/elements.css">
    <link rel="stylesheet" type="text/css" href="styles/main_styles.css">
    <link rel="stylesheet" type="text/css" href="styles/bootstrap4/bootstrap.min.css">
    <title>Orario Missa</title>
</head>

<body>
    <section id="contact" class="wow fadeInUp">
        <div class="services">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="section_title">
                            <h2>HORARIO IHA SEMANA IDA NIA LARAN</h2>
                        </div>
                    </div>
                </div>
                <div class="row services_row">


                    <!-- Service -->
                    <?php
                    $qry = mysqli_query($konek, "SELECT * FROM tbl_file where kode order by kode limit 200");
                    while ($data = mysqli_fetch_assoc($qry)) {
                    ?>

                        <div class="col-lg-4 col-md-6 service_col">

                            <div class="service text-center trans_200">
                                <div class="service_icon"><img class="svg" src="images/alarm-clock.svg" alt=""></div>
                                <div class="service_title trans_200"><?php echo $data['kategori']; ?></div>
                                <div class="service_text">
                                    <div class="service_title trans_200"><?php echo $data['judul']; ?></div>

                                </div>
                                <div class="button dept_button"><a href="detallu_orario.php?id=<?php echo base64_encode($data['kategori']); ?>">READ MORE</a></div>
                            </div>


                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </section>
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/custom.js"></script>
</body>
<h4 align="center">
    <?php include 'footer.php'; ?>
</h4>