<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM book WHERE id_event='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<section class="statistics">
  <form method="POST" enctype="multipart/form-data">

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">TITLE</label>
      <div class="col-sm-10">
        <td><input type="text" name="txttitle" value="<?php echo $data['title'] ?>"></td>
      </div>
    </div>
    
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">ORGANIZER</label>
      <div class="col-sm-10">
        <input type="text" name="txtresponsavel" value="<?php echo $data['responsavel'] ?>" class="form-control is-valid" placeholder="JUDUL NEWS / ARTIKEL">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">PHONE NUMBER</label>
      <div class="col-sm-10">
        <input type="text" name="txtphnumber" value="<?php echo $data['phone_nu'] ?>" class="form-control is-valid" placeholder="JUDUL NEWS / ARTIKEL">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DATE</label>
      <div class="col-sm-10">
        <input type="date" name="txtdata" value="<?php echo $data['date'] ?>" class="form-control is-valid">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">START</label>
      <div class="col-sm-10">
        <input type="time" name="txtstart" value="<?php echo $data['start'] ?>" class="form-control is-valid">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">END</label>
      <div class="col-sm-10">
        <input type="time" name="txtend" value="<?php echo $data['end'] ?>" class="form-control is-valid">
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DESCRIPTION</label>
      <div class="col-sm-10">
        <textarea class="form-control" id="alamat" placeholder="deskrisaun" name="txtdeskrisaun" required><?php echo $data['desk']; ?></textarea>
      </div>
    </div>

    <!-- <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">STATUS</label>
      <div class="col-sm-10">
        <input type="text" name="txtstatus" value="" class="form-control is-valid" placeholder="Status Berita">
      </div>
    </div> -->

    <div class="form-group row has-success">
                        <label style="text-align:justify;" for="nivel">STATUS</label>
                        <div class="col-sm-2">
                        <select name="txtstatus">
                            <option value="accept">Confirmed</option>
                            <option value="not_accept">Unconfirmed</option>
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
  $txtdata = $_POST['txtdata'];
  $txtstart = $_POST['txtstart'];
  $txtend = $_POST['txtend'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtstatus = $_POST['txtstatus'];


  // $nama_file   = $_FILES['txtfigura']['name'];
  // $lokasi_file = $_FILES['txtfigura']['tmp_name'];
  $edit = mysqli_query($konek, "UPDATE  book SET title='$txttitle',responsavel='$txtresponsavel',phone_nu='$txtphnumber',date='$txtdata',start='$txtstart',end='$txtend',desk='$txtdeskrisaun', status='$txtstatus' WHERE id_event='$id'");
  if ($edit) {
    // if (!empty($lokasi_file)) {
    //   move_uploaded_file($lokasi_file, "../img/blog/$nama_file");

?>

    <script type="text/javascript">
      document.location.href = "avizu_fosai.php";
    </script>
<?php
  } else {
    echo "Iha Problema iha ita nia Coding";
  }
  // }
}
?>

<?php include 'footer.php'; ?>