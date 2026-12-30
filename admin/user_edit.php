<?php
session_start();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM user WHERE id_user='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Edit User</h1>

          <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="txttitle" class="form-label fw-semibold small">Username</label>
              <input id="txttitle" type="text" class="form-control" name="txttitle" value="<?php echo htmlspecialchars($data['username']); ?>">
            </div>
            
            <div class="mb-3">
              <label for="txtresponsavel" class="form-label fw-semibold small">Password</label>
              <input id="txtresponsavel" type="text" class="form-control" name="txtresponsavel" value="<?php echo htmlspecialchars($data['password']); ?>" placeholder="Password">
            </div>

            <div class="mb-3">
              <label for="txtphnumber" class="form-label fw-semibold small">Email</label>
              <input id="txtphnumber" type="text" class="form-control" name="txtphnumber" value="<?php echo htmlspecialchars($data['email']); ?>" placeholder="Email">
            </div>

            <div class="mb-4">
              <label for="nivel" class="form-label fw-semibold small">Nivel</label>
              <select id="nivel" class="form-select" name="nivel">
                <option value="admin" <?php echo ($data['nivel'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                <option value="normal" <?php echo ($data['nivel'] === 'normal') ? 'selected' : ''; ?>>Normal</option>
              </select>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <input type="submit" name="btnedit" class="btn btn-primary px-4 fw-semibold" value="UPDATE">
              <a href="user_fosai.php" class="btn btn-outline-secondary px-4 fw-semibold">Cancel</a>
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
  $txtdata = $_POST['nivel'];

  $edit = mysqli_query($konek, "UPDATE user SET username='$txttitle', password='$txtresponsavel',email='$txtphnumber',nivel='$txtdata' WHERE id_user='$id'");
  if ($edit) {
?>
    <script type="text/javascript">
      document.location.href = "user_fosai.php";
    </script>
<?php
  } else {
    echo "Iha Problema iha ita nia Coding";
  }
}
?>

<?php include 'footer.php'; ?>
