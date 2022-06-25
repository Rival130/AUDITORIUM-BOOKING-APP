<?php include 'koneksaun.php';

$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_orario WHERE orario_loron='$id'");
$data  = mysqli_fetch_array($sqlku);

?>

<head>
    <title>IGREJA MOTAEL - <?php echo $data['titulu']; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<div class="contacts">
    <a href="orario.php" class="btn show-false">Back</a>
</div>

<section class="content">
    <section class="about">

        <section class="show-false">
            <h3 class="show-true">Loron : <?php echo $data['orario_loron']; ?></h3>
            <div class="show-true">Data : <?php echo $data['data_publika']; ?></div>
            <div>
                <p class="show-true">Loron ne'ebe Publika : <?php echo $data['orario_loron']; ?> </p>
                <p class="show-true">Editor : <?php echo $data['user']; ?></p>
            </div>
        </section>

        <section>
            <div class="print">
                <input type="button" value="Print" class="btn show-false" title="Print Sai" onclick="window.print()">

                <div class="titulu">
                    <img src="img/logo.png" alt="foto" width="100" height="100">
                </div>

                <div class="publik">
                    <p class="show-true">ARQUIDIOCESE PAROQUIA DE MOTAEL</p>
                    <p class="show-true">PAROQUIA DE MOTAEL</p>
                    <p class="show-true">RUA DE KARKETU MOTA-AIN</p>
                </div>

                <p class="show-true"><?php echo $data['deskrisaun']; ?></p>
            
            </div>
        </section>

    </section>
</section>


<?php include 'footer.php'; ?>