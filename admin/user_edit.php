<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM user WHERE id_user='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<section class="statistics">
  <div class="admin-card form-card">
    <h3>Edit User</h3>
    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label for="txttitle" class="form-control-label">Username</label>
        <input id="txttitle" type="text" name="txttitle" value="<?php echo htmlspecialchars($data['username']); ?>">
      </div>
      
      <div class="form-group">
        <label for="txtresponsavel" class="form-control-label">Password</label>
        <input id="txtresponsavel" type="text" name="txtresponsavel" value="<?php echo htmlspecialchars($data['password']); ?>" class="form-control is-valid" placeholder="Password">
      </div>

      <div class="form-group">
        <label for="txtphnumber" class="form-control-label">Email</label>
        <input id="txtphnumber" type="text" name="txtphnumber" value="<?php echo htmlspecialchars($data['email']); ?>" class="form-control is-valid" placeholder="Email">
      </div>

      <div class="form-group">
        <label for="nivel" class="form-control-label">Nivel</label>
        <select id="nivel" name="nivel">
          <option value="admin" <?php echo ($data['nivel'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
          <option value="normal" <?php echo ($data['nivel'] === 'normal') ? 'selected' : ''; ?>>Normal</option>
        </select>
      </div>

      <div class="form-actions">
        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE">
        <a href="user_fosai.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</section>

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
