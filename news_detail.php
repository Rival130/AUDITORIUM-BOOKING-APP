<?php include 'header.php';

error_reporting(0);
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_avizu WHERE id_avizu='$id'");
$data  = mysqli_fetch_array($sqlku);

?>

<head>
	<title>Igreja Motael - <?php echo $data['titulu_avizu']; ?></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>

<section class="content">
    <section class="about">
    	<div class="desc">
            <!-- <div class="home_background parallax-window" data-parallax="scroll" data-image-src="img/gambar/juduln.jpg" data-speed="0.8"></div> -->
            
            <h2> <?php echo $data['titulu_avizu']; ?></h2>

            <div>
                <div>
                    <p>Data Publika : <?php echo $data['data_publika']; ?></p>
                    <p>Publika Husi : <?php echo $data['user']; ?></p>
                    <img src="img/blog/<?php echo $data['figura']; ?>" alt="">
                </div>
                <p> <?php echo $data['deskrisaun_avizu']; ?></p>
            </div>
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

	
	<aside>
        <h2 class="sidebar_title">Lista Avizu Sira</h2>
                    
            <!-- <div class="sidebar_search">
                <form action="#" id="sidebar_search_form" class="sidebar_search_form">
                    <input type="text" class="search_input" placeholder="Search" required="required">
                    <button class="search_button"><img src="images/search.png" alt=""></button>
                </form>
            </div> -->

        <div class="avizu-sira">
            <ul>

                <?php
                    $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                    while ($data = mysqli_fetch_assoc($qry)) {
                ?>

                <li><a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></li>
                    
                <?php }
                ?>

            </ul> 
        </div>
    </aside>
</section>

<?php include 'footer.php'; ?>