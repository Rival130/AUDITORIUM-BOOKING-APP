<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM user WHERE id_user='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<section class="statistics">
  <form method="POST" enctype="multipart/form-data">

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Username</label>
      <div class="col-sm-10">
        <td><input type="text" name="txttitle" value="<?php echo $data['username'] ?>"></td>
      </div>
    </div>
    
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Password</label>
      <div class="col-sm-10">
        <input type="text" name="txtresponsavel" value="<?php echo $data['password'] ?>" class="form-control is-valid" placeholder="JUDUL NEWS / ARTIKEL">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Email</label>
      <div class="col-sm-10">
        <input type="text" name="txtphnumber" value="<?php echo $data['email'] ?>" class="form-control is-valid" placeholder="JUDUL NEWS / ARTIKEL">
      </div>
    </div>

    <!-- <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Nivel</label>
      <div class="col-sm-10">
        <input type="text" name="txtdata" value="" class="form-control is-valid">
      </div>
    </div> -->

    <div class="form-group row has-success">
                        <label style="text-align:justify;" for="nivel">Nivel</label>
                        <div class="col-sm-2">
                        <select name="nivel">
                            <option value="admin">Admin</option>
                            <option value="normal">Normal</option>
                        </select>
                        </div>
                    </div>

    <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE">
  </form>
</section>

<?php
if (isset($_POST["btnedit"])) {
  $txttitle = $_POST['txttitle'];
  $txtresponsavel = $_POST['txtresponsavel'];
  $txtphnumber = $_POST['txtphnumber'];
  $txtdata = $_POST['nivel'];

  // $nama_file   = $_FILES['txtfigura']['name'];
  // $lokasi_file = $_FILES['txtfigura']['tmp_name'];
  $edit = mysqli_query($konek, "UPDATE user SET username='$txttitle', password='$txtresponsavel',email='$txtphnumber',nivel='$txtdata' WHERE id_user='$id'");
  if ($edit) {
    // if (!empty($lokasi_file)) {
    //   move_uploaded_file($lokasi_file, "../img/blog/$nama_file");

?>

    <script type="text/javascript">
      document.location.href = "user_fosai.php";
    </script>
<?php
  } else {
    echo "Iha Problema iha ita nia Coding";
  }
  // }
}
?>

<?php include 'footer.php'; ?>