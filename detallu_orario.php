<?php include 'koneksaun.php';

$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbl_file WHERE kategori='$id'");
$data  = mysqli_fetch_array($sqlku);

?>

<head>
    <title>IGREJA MOTAEL - <?php echo $data['judul']; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<div class="contacts">
    <a href="orario.php" class="btn show-false">Back</a>
</div>

<section>
    <div class="print">
        <input type="button" value="Print" class="btn show-false" title="Print Sai" onclick="window.print()">
       
        <div class="titulu">
            <h3 class="show-true">Loron : <?php echo $data['kategori']; ?></h3>
            <h3 class="show-true">Data : <?php echo $data['tgl_posting']; ?></h3>
        </div>

        <div class="publik">
            <p class="show-true">Loron ne'ebe Publika : <?php echo $data['tgl_posting']; ?> </p>
            <p class="show-true">Autor : <?php echo $data['user']; ?></p>
        </div>
        
        <p class="show-true"><?php echo $data['konten'];?></p>
    </div>
</section>

<?php include 'footer.php'; ?>