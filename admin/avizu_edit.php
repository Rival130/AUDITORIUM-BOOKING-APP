<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM book WHERE id_event='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<section class="statistics">
  <div class="admin-card form-card">
    <h3>Edit Event Booking</h3>
    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label for="txttitle" class="form-control-label">TITLE</label>
        <input id="txttitle" type="text" name="txttitle" value="<?php echo htmlspecialchars($data['title']); ?>">
      </div>
      
      <div class="form-group">
        <label for="txtresponsavel" class="form-control-label">ORGANIZER</label>
        <input id="txtresponsavel" type="text" name="txtresponsavel" value="<?php echo htmlspecialchars($data['responsavel']); ?>" class="form-control is-valid" placeholder="Organizer Name">
      </div>

      <div class="form-group">
        <label for="txtphnumber" class="form-control-label">PHONE NUMBER</label>
        <input id="txtphnumber" type="text" name="txtphnumber" value="<?php echo htmlspecialchars($data['phone_nu']); ?>" class="form-control is-valid" placeholder="Phone Number">
      </div>

      <div class="form-group">
        <label for="txtdata" class="form-control-label">DATE</label>
        <input id="txtdata" type="date" name="txtdata" value="<?php echo htmlspecialchars($data['date']); ?>" class="form-control is-valid">
      </div>

      <div class="form-group">
        <label for="txtstart" class="form-control-label">START</label>
        <input id="txtstart" type="time" name="txtstart" value="<?php echo htmlspecialchars($data['start']); ?>" class="form-control is-valid">
      </div>

      <div class="form-group">
        <label for="txtend" class="form-control-label">END</label>
        <input id="txtend" type="time" name="txtend" value="<?php echo htmlspecialchars($data['end']); ?>" class="form-control is-valid">
      </div>

      <div class="form-group">
        <label for="alamat" class="form-control-label">DESCRIPTION</label>
        <textarea class="form-control" id="alamat" placeholder="deskrisaun" name="txtdeskrisaun" required><?php echo htmlspecialchars($data['desk']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="txtstatus" class="form-control-label">STATUS</label>
        <select id="txtstatus" name="txtstatus">
          <option value="accept" <?php echo ($data['status'] === 'accept') ? 'selected' : ''; ?>>Confirmed</option>
          <option value="not_accept" <?php echo ($data['status'] === 'not_accept') ? 'selected' : ''; ?>>Unconfirmed</option>
        </select>
      </div>

      <div class="form-actions">
        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE">
        <a href="avizu_fosai.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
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

  $edit = mysqli_query($konek, "UPDATE  book SET title='$txttitle',responsavel='$txtresponsavel',phone_nu='$txtphnumber',date='$txtdata',start='$txtstart',end='$txtend',desk='$txtdeskrisaun', status='$txtstatus' WHERE id_event='$id'");
  if ($edit) {
?>
    <script type="text/javascript">
      document.location.href = "avizu_fosai.php";
    </script>
<?php
  } else {
    echo "Iha Problema iha ita nia Coding";
  }
}
?>

<?php include 'footer.php'; ?>
