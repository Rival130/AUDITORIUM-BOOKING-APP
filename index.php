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

    <section class="content">
        <section class="about">
                <!-- <div class="news_image">
                    <img src="img/blog/<?php echo $data['figura']; ?>" alt="">
                    <h2 class="news_day">Avizu sira</h2>
                </div> -->

            <div class="avizu-grid">
                <?php
                    $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                    while ($data = mysqli_fetch_assoc($qry)) {
                ?>

                <div class="grid-item">
                    <div><?php echo $data['data_publika']; ?></div>
                    <h3><a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></h3>
                    <div>
                        <ul><li class="news_author"><span>Publika husi: </span><h4 href="#"> <?php echo $data['user']; ?></h4></li></ul>
                    </div>
                    <div class="button">
                        <a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>" class="btn">Detallu</a>
                    </div>
                </div>

                <?php }
                ?>

            </div>
        
            <div class="container">
                    <h2 id="sendmessage">Konsultasaun/Haruka Mensajen</h2>
                    <div id="errormessage"></div>
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <input type="text" name="txtnaran" class="form-control" id="name" placeholder="Naran Kompletu" data-rule="minlen:4" required oninvalid="this.setCustomValidity('Prense Lai Naran!')" oninput="setCustomValidity('')"> </input>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="email" class="form-control" name="txtemail" id="email" placeholder="Email" data-rule="email" required oninvalid="this.setCustomValidity('Email Sei Mamuk!, Favor Priense')" oninput="setCustomValidity('')"> </input>
                            </div>
                        </div>

                        <div class="form-group input-end">
                            <input type="text" class="form-control" name="txthandphone" id="subject" placeholder="HandPhone" required oninvalid="this.setCustomValidity('Numeru Telefoni Mammuk Hela')" oninput="setCustomValidity('')"> </input>
                        </div>

                        <div class="form-group">
                            <textarea class="form-control" name="txtmensagem" rows="5" data-rule="required" data-msg="Mensagem Labele mamuk" placeholder="Message"></textarea>
                        </div>

                        <input type="submit" name="btnsimpan" class="btn" value="Haruka">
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
        </section>

        <!-- <aside>
            <h2 class="sidebar_title">Lista Avizu Sira</h2> -->
                    
            <!-- <div class="sidebar_search">
                <form action="#" id="sidebar_search_form" class="sidebar_search_form">
                    <input type="text" class="search_input" placeholder="Search" required="required">
                    <button class="search_button"><img src="images/search.png" alt=""></button>
                </form>
            </div> -->

            <!-- <div class="avizu-sira">
                <ul>

                    <?php
                        $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                        while ($data = mysqli_fetch_assoc($qry)) {
                    ?>

                    <li><a href="index.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></li>
                    
                    <?php }
                    ?>

                </ul> 
            </div>
        </aside> -->
    </section>

    <?php include 'footer.php'; ?>
    
</body>

</html>