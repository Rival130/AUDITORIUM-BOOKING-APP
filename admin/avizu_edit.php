<?php
session_start();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM book WHERE id_event='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Edit Event Booking</h1>

          <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="txttitle" class="form-label fw-semibold small">TITLE</label>
              <input id="txttitle" type="text" class="form-control" name="txttitle" value="<?php echo htmlspecialchars($data['title']); ?>">
            </div>
            
            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label for="txtresponsavel" class="form-label fw-semibold small">ORGANIZER</label>
                <input id="txtresponsavel" type="text" class="form-control" name="txtresponsavel" value="<?php echo htmlspecialchars($data['responsavel']); ?>" placeholder="Organizer Name">
              </div>
              <div class="col-12 col-sm-6">
                <label for="txtphnumber" class="form-label fw-semibold small">PHONE NUMBER</label>
                <input id="txtphnumber" type="text" class="form-control" name="txtphnumber" value="<?php echo htmlspecialchars($data['phone_nu']); ?>" placeholder="Phone Number">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-4">
                <label for="txtdata" class="form-label fw-semibold small">DATE</label>
                <input id="txtdata" type="date" class="form-control" name="txtdata" value="<?php echo htmlspecialchars($data['date']); ?>">
              </div>
              <div class="col-12 col-sm-4">
                <label for="txtstart" class="form-label fw-semibold small">START</label>
                <input id="txtstart" type="time" class="form-control" name="txtstart" value="<?php echo htmlspecialchars($data['start']); ?>">
              </div>
              <div class="col-12 col-sm-4">
                <label for="txtend" class="form-label fw-semibold small">END</label>
                <input id="txtend" type="time" class="form-control" name="txtend" value="<?php echo htmlspecialchars($data['end']); ?>">
              </div>
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label fw-semibold small">DESCRIPTION</label>
              <textarea class="form-control" id="alamat" rows="4" placeholder="deskrisaun" name="txtdeskrisaun" required><?php echo htmlspecialchars($data['desk']); ?></textarea>
            </div>

            <div class="mb-4">
              <label for="txtstatus" class="form-label fw-semibold small">STATUS</label>
              <select id="txtstatus" class="form-select" name="txtstatus">
                <option value="accept" <?php echo ($data['status'] === 'accept') ? 'selected' : ''; ?>>Confirmed</option>
                <option value="not_accept" <?php echo ($data['status'] === 'not_accept') ? 'selected' : ''; ?>>Unconfirmed</option>
              </select>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <input type="submit" name="btnedit" class="btn btn-primary px-4 fw-semibold" value="UPDATE">
              <a href="avizu_fosai.php" class="btn btn-outline-secondary px-4 fw-semibold">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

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
