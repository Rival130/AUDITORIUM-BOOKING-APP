<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Kartorio</title>
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="header medium">
            <h2>Kartorio</h2>
        </section>

        <section class="content about">
            <div class="avizu-grid">
                <?php $qry = mysqli_query($konek, "SELECT * FROM tbla_kartorio where id_kartorio order by id_kartorio limit 200");
                while ($data = mysqli_fetch_assoc($qry)) { ?>

                    <div class="grid-item orariu-item">
                        <div class="grid-category">
                            <img src="img/kartorio.jpeg" alt="clock">
                            <h3><?php echo $data['krtorio_knba']; ?></h3>
                        </div>
                        <div class="grid-title">
                            <p><?php echo $data['krtorio_titulu']; ?></p>
                        </div>
                        <div class="grid-details"><a class="btn" href="kartorio_detallu.php?id=<?php echo base64_encode($data['krtorio_knba']); ?>">Detallu</a></div>
                    </div>

                <?php } ?>
            </div>

            <?php $qry = mysqli_query($konek, "SELECT * FROM tbla_kartorio where id_kartorio order by id_kartorio limit 1");
            while ($data = mysqli_fetch_assoc($qry)) { ?>
                <aside>
                    <h1 align="center"> Horário de atendimento: <?php echo $data['h_atend']; ?></h1>
                </aside>
            <?php } ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>