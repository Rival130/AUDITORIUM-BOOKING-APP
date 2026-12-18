<?php
include '../koneksaun.php';

if (isset($_POST["btnrai"])) {
  $txtusername = $_POST['txtusername'];
  $txtpassword = $_POST['txtpassword'];
  // $txtphone = $_POST['txtphone'];
  $txtemail = $_POST['txtemail'];
  $simpan = mysqli_query($konek, "INSERT INTO user (username,password,email) VALUES ('$txtusername','$txtpassword','$txtemail')");
?>

  <script type="text/javascript">
    alert('Dadus rai ho susesu');
    document.location.href = "index.php";
  </script>
<?php
  // }
}
?>