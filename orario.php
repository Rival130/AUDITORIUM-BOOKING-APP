<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Orario Missa</title>
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="header medium">
            <h2>HORARIO IHA SEMANA IDA NIA LARAN</h2>
        </section>

        <section class="about">
            <div class="orariu-grid">

                <?php $qry = mysqli_query($konek, "SELECT * FROM tbla_orario where id_orario order by id_orario limit 200");
                while ($data = mysqli_fetch_assoc($qry)) { ?>

                    <div class="grid-item orariu-item">
                        <div class="grid-category">
                            <img src="images/9.00am.png" alt="clock">
                            <h3><?php echo $data['orario_loron']; ?></h3>
                        </div>
                        <div class="grid-title">
                            <p><?php echo $data['titulu']; ?></p>
                        </div>
                        <div class="grid-details"><a class="btn" href="detallu_orario.php?id=<?php echo base64_encode($data['orario_loron']); ?>">Detallu</a></div>
                    </div>

                <?php } ?>

            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>