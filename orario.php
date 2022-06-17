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
    <section class="about">
        <!-- Contact Form -->

        <div class="container">
            <div class="form">
                <div id="sendmessage">KONSULTASAUN / HARUKA MENSAGEM</div>
                <div id="errormessage"></div>
                <form method="POST" action="">


                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <input type="text" name="txtnaran" class="form-control" id="name" placeholder="Naran Kompletu" data-rule="minlen:4" required oninvalid="this.setCustomValidity('Prense Lai Naran!')" oninput="setCustomValidity('')"> </input>
                            <!-- <div class="validation"></div> -->
                        </div>
                        <div class="form-group col-md-6">
                            <input type="email" class="form-control" name="txtemail" id="email" placeholder="Email" data-rule="email" required oninvalid="this.setCustomValidity('Email Sei Mamuk!, Favor Priense')" oninput="setCustomValidity('')"> </input>
                            <!-- <div class="validation"></div> -->
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="txthandphone" id="subject" placeholder="HandPhone" required oninvalid="this.setCustomValidity('Numeru Telefoni Mammuk Hela')" oninput="setCustomValidity('')"> </input>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" name="txtmensagem" rows="5" data-rule="required" data-msg="Mensagem Labele mamuk" placeholder="Message"></textarea>
                        <!-- <div class="validation"></div> -->
                    </div>

                    <input type="submit" name="btnsimpan" class="btn btn-primary" value="Haruka Mensagem">
                </form>
                <?php
                if (isset($_POST["btnsimpan"])) {
                    $txtnaran = mysqli_real_escape_string($konek, $_POST['txtnaran']);
                    $txtemail = mysqli_real_escape_string($konek, $_POST['txtemail']);
                    $txthandphone = mysqli_real_escape_string($konek, $_POST['txthandphone']);
                    $txtmensagem = mysqli_real_escape_string($konek, $_POST['txtmensagem']);
                    $tglreg = date("Y-m-d H:i:s");
                    $simpan1 = mysqli_query($konek, "INSERT INTO tbla_mensagem (naran,nu_telfoni,email,mensagem,data) VALUES ('$txtnaran','$txthandphone','$txtemail','$txtmensagem','$tglreg')");
                    if ($simpan1) {
                ?>
                        <script type="text/javascript">
                            alert('Obrigado ita nia Mensagem haruka ona, Ami sei Kontaktu liu husi Email ka WhatsAppSS');
                            document.location.href = "orario.php";
                        </script>
                <?php
                    } else {
                        echo "Falla Atu Rai Data";
                    }
                }
                ?>
            </div>
        </div>
        </div>
    </section>


    <?php include 'footer.php'; ?>
</body>