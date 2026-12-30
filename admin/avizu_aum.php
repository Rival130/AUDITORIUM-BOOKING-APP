<?php
include 'header.php'; ?>

<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Publika Avizu</h1>

          <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label fw-semibold small">LORON</label>
              <select name="txtloron" class="form-select">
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

            <div class="mb-3">
              <label class="form-label fw-semibold small">TITULU AVIZU</label>
              <input type="text" name="txttitulu" class="form-control" placeholder="Titulu Avizu / Artikel">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold small">DESKRISAUN AVIZU</label>
              <textarea class="form-control ckeditor" id="ckedtor" name="txtdeskrisaun" rows="4"></textarea>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-sm-6">
                <label class="form-label fw-semibold small">DATA PUBLIKA</label>
                <input type="date" name="txtdata" class="form-control">
              </div>
              <div class="col-12 col-sm-6">
                <label class="form-label fw-semibold small">Naran Husi Editor</label>
                <select name="txtuser" class="form-select">
                  <option>---</option>
                  <option>Alvario Soares</option>
                  <option>Martinho Soares Locatelli</option>
                </select>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold small">STATUS</label>
              <input type="text" name="txtstatus" class="form-control" placeholder="Status Avizu">
            </div>

            <div class="d-flex flex-wrap gap-2">
              <input type="submit" name="btnsimpan" class="btn btn-primary px-4 fw-semibold" value="PUBLIKA AVIZU">
              <a href="avizu_fosai.php" class="btn btn-outline-secondary px-4 fw-semibold">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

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
