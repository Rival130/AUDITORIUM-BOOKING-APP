<?php
include 'header.php'; ?>

<section class="statistics">
  <form method="POST" enctype="multipart/form-data">

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">LORON</label>
      <div class="col-sm-10">
        <!-- <input type="text" name="txtkrtoriotitulu" class="form-control is-valid" placeholder=""> -->
        <td><select name="txtloron" placeholder="">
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
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">TITULU AVIZU</label>
      <div class="col-sm-10">
        <input type="text" name="txttitulu" class="form-control is-valid" placeholder="Titulu Avizu / Artikel">
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DESKRISAUN AVIZU</label>
      <div class="col-sm-10">
        <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun"></textarea>
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DATA PUBLIKA</label>
      <div class="col-sm-10">
        <input type="date" name="txtdata" class="form-control is-valid">
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Naran Husi Editor</label>
      <div class="col-sm-10">
        <!-- <input type="text" name="txtuser" class="form-control is-valid" placeholder="Naran Editor Ne'ebe Publika "><input type="text" name="txtuser" class="form-control is-valid" placeholder="Naran Editor Ne'ebe Publika "> -->
        <td><select name="txtuser" placeholder="">
            <option>---</option>
            <option>Alvario Soares</option>
            <option>Martinho Soares Locatelli</option>
          </select>
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">STATUS</label>
      <div class="col-sm-10">
        <input type="text" name="txtstatus" class="form-control is-valid" placeholder="Status Avizu">
      </div>
    </div>
    <!-- <div class="form-group row has-success">
            <label class="col-sm-2 form-control-label">FIGURA</label>
            <div class="col-sm-10">
              <input type="file" name="txtfigura" class="form-control is-valid" placeholder="#">
            </div>
          </div> -->
    <input type="submit" name="btnsimpan" class="btn btn-primary" value="PUBLIKA AVIZU">
  </form>
</section>

<?php
if (isset($_POST["btnsimpan"])) {
  $txtloron = $_POST['txtloron'];
  // $txtkategori =$_POST['txtkategori'];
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