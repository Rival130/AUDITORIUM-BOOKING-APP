<?php include 'header.php';

$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbl_file WHERE kategori='$id'");
$data  = mysqli_fetch_array($sqlku);

?>

<head>
    <title>GIKI - <?php echo $data['judul']; ?></title>
    <link rel="stylesheet" type="text/css" href="styles/news.css">
    <link rel="stylesheet" type="text/css" href="styles/news_responsive.css">
</head>
</br>
</br>
</br>

<h3>Loron : <?php echo $data['kategori']; ?></h3>
<h3>Data : <?php echo $data['tgl_posting']; ?></h3>



<!-- News -->


<div class="news">
    <div class="container">
        <div class="row">

            <!-- News Posts -->
            <div class="col-lg-8">
                <div class="news_posts">
                    <!-- News Post -->
                    <div class="news_post">
                        <div class="news_image">
                            <p>Loron ne'ebe Publika : <?php echo $data['tgl_posting']; ?> </p>
                            <p>Autor : <?php echo $data['user']; ?></p>

                        </div>
                        <p> <?php echo $data['konten']; ?></p>
                    </div>
                </div>
            </div>
            <!-- Sidebar -->

        </div>
    </div>
</div>
<?php include 'footer.php'; ?>