<?php
session_start();
require '../koneksaun.php';

if (isset($_POST["btnbook"])) {
  $txtid = $_SESSION['id'];
  $txttile = $_POST['txttitle'];
  $txtresp = $_POST['txtresp'];
  $txtphnumber = $_POST['txtphnumber'];
  $txtdate = $_POST['date'];
  $txtstart = $_POST['start'];
  $txtend = $_POST['end'];
  $txtdesc = $_POST['txtdesc'];

  // Check if the date already exists in the database
  $sql = "SELECT * FROM book WHERE date = '$txtdate'";
  $result = mysqli_query($konek, $sql);

  if (mysqli_num_rows($result) > 0) {
    // The date already exists
    ?>

  <script type="text/javascript">
    alert('Unable to book! Date booked!');
    document.location.href = "booking-page.php";
  </script>

<?php
  } else {
    // The date does not exist, proceed with the booking
    $rai = mysqli_query($konek, "INSERT INTO book (title,id_user,responsavel,phone_nu,date,start,end,desk) VALUES ('$txttile','$txtid','$txtresp','$txtphnumber','$txtdate','$txtstart','$txtend','$txtdesc')");
?>

  <script type="text/javascript">
    alert('Dadus rai no publika ho susesu');
    document.location.href = "home.php";
  </script>

<?php

  }
}
?>