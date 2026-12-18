<?php
include 'header.php'; ?>

<section class="statistics">
  <div class="admin-card form-card">
    <h3>Publika Avizu</h3>
    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label class="form-control-label">LORON</label>
        <select name="txtloron">
          <option>---</option>
          <option>SEGUNDA - FEIRA</option>
          <option>TERCA - FEIRA</option>
          <option>QUARTA - FEIRA</option>
          <option>QUINTA - FEIRA</option>
          <option>SEXTA - FEIRA</option>
          <option>SABADO</option>
          <option>DOMINGO</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-control-label">TITULU AVIZU</label>
        <input type="text" name="txttitulu" class="form-control is-valid" placeholder="Titulu Avizu / Artikel">
      </div>

      <div class="form-group">
        <label class="form-control-label">DESKRISAUN AVIZU</label>
        <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun"></textarea>
      </div>

      <div class="form-group">
        <label class="form-control-label">DATA PUBLIKA</label>
        <input type="date" name="txtdata" class="form-control is-valid">
      </div>

      <div class="form-group">
        <label class="form-control-label">Naran Husi Editor</label>
        <select name="txtuser">
          <option>---</option>
          <option>Alvario Soares</option>
          <option>Martinho Soares Locatelli</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-control-label">STATUS</label>
        <input type="text" name="txtstatus" class="form-control is-valid" placeholder="Status Avizu">
      </div>

      <div class="form-actions">
        <input type="submit" name="btnsimpan" class="btn btn-primary" value="PUBLIKA AVIZU">
        <a href="avizu_fosai.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</section>

<?php
if (isset($_POST["btnsimpan"])) {
  $txtloron = $_POST['txtloron'];
  $txttitulu = $_POST['txttitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  $txtuser = $_POST['txtuser'];
  $txtstatus = $_POST['txtstatus'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_avizu (loron,titulu_avizu,deskrisaun_avizu,data_publika,user,status) VALUES ('$txtloron','$txttitulu','$txtdeskrisaun','$txtdata','$txtuser','$txtstatus')");
  if (!empty($lokasi_file)) {
    move_uploaded_file($lokasi_file, "../img/blog/$nama_file");
    echo "Dadus rai no publika ho susesu";
?>
    <script type="text/javascript">
      alert('Ita boot nia dadus rai no publika ho susesu');
      document.location.href = "avizu_fosai.php";
    </script>
<?php
  }
}
?>

<?php include 'footer.php'; ?>
