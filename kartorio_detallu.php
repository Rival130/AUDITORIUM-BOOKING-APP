<?php include 'koneksaun.php';
error_reporting(0);
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_kartorio WHERE krtorio_knba='$id'");
$data  = mysqli_fetch_array($sqlku);
$no++;

?>

<head>
    <title>IGREJA MOTAEL - <?php echo $data['krtorio_titulu']; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<div class="contacts">
    <a href="kartorio.php" class="btn show-false">Back</a>
</div>

<section class="content">
    <section class="about">
        <section class="show-false">
            <h3 class="show-true">Loron : <?php echo $data['data_publika']; ?></h3>
            <!-- <h3 class="show-true">Data : <?php echo $data['']; ?></h3> -->
            <p class="show-true">Loron ne'ebe Publika : <?php echo $data['data_publika']; ?> </p>
            <p class="show-true">Editor : <?php echo $data['user']; ?></p>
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

                <table class="tabela-avizu" border="1" cellpadding="10" cellspacing="1" style="width:500px">
                    <thead>
                        <tr>
                            <!-- <th>Nu.</th> -->
                            <th>DESKRISAUN DEKLARASAUN</th>
                            <!-- <th>FOLIN</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <!-- <td align="center"><?php echo $no ?></td> -->
                            <td align="center"><?php echo $data['krtorio_deskrisaun']; ?></td>
                            <!-- <td align="center">$ <?php echo $data['folin']; ?></td> -->
                        </tr>
                    </tbody>
                </table>

                <!-- <div class="padre">
                    <h3>Padre Paroco</h3>
                    <div class="assina"><i>sign here</i></div>
                    <div><?php echo $data['pdre_prco']; ?></div>
                </div> -->
                <div class="padre" align="right">
                    <table border="0" cellpadding="" cellspacing="50" style="width:500px">
                        <thead>
                            <tr>
                                <th>Padre Paroco</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <?php
                                $qry = mysqli_query($konek, "SELECT * FROM tbla_padre WHERE pdre_kategoria='Padre Paroco'");
                                while ($data = mysqli_fetch_assoc($qry)) { ?>
                                    <td align="center"><?php echo $data['naran_padre']; ?></td>
                                <?php } ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </section>
</section>

<?php include 'footer.php'; ?>