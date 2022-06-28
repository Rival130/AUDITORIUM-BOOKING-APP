<?php
include 'header.php'; ?>

<section class="statistics">
  <form method="POST" enctype="multipart/form-data">

    <!-- <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="master.php">Home</a></li>
        <li class="breadcrumb-item active">Mr. Admin
        <li class="breadcrumb-item active"> Aumenta Aktividade</li>
        </li>
      </ul> -->

    <!-- <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">LORON</label>
      <div class="col-sm-10">
        <input type="text" name="txtloron" class="form-control is-valid" placeholder="Orario iha Loron!">
      </div>
    </div> -->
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
      <label class="col-sm-2 form-control-label">NARAN AKTIVIDADE</label>
      <div class="col-sm-10">
        <input type="text" name="txttitulu" class="form-control is-valid" placeholder="Titulu Orario">
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DESKRISAUN AKTIVIDADE</label>
      <div class="col-sm-10">
        <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun"></textarea>
      </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label"> DATA AKTIVIDADE</label>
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
      <label class="col-sm-2 form-control-label" hidden="">STATUS</label>
      <div class="col-sm-10">
        <input type="text" name="txtstatus" hidden="" class="form-control is-valid" placeholder="#">
      </div>
    </div>
    <!--   <div class="form-group row has-success">
                      <label class="col-sm-2 form-control-label">Gambar </label>
                      <div class="col-sm-10">
                        <input type="file" name="txtgambar" class="form-control is-valid" placeholder="Status Berita">
                      </div>
        </div> -->
    <input type="submit" name="btnrai" class="btn btn-primary" value="RAI AKTIVIDADE">
  </form>
</section>

<?php
if (isset($_POST["btnrai"])) {
  $txtloron = $_POST['txtloron'];
  $txttitulu = $_POST['txttitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  $txtuser = $_POST['txtuser'];
  $txtstatus = $_POST['txtstatus'];
  // $nama_file   = $_FILES['txtgambar']['name'];
  // $lokasi_file = $_FILES['txtgambar']['tmp_name'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_orario (orario_loron,titulu,deskrisaun,data_publika,user,status) VALUES ('$txtloron','$txttitulu','$txtdeskrisaun','$txtdata','$txtuser','$txtstatus')");
  // //       if(!empty($lokasi_file)){
  // // move_uploaded_file($lokasi_file, "project/$nama_file");
  // echo "Data Berhasil di simpan";
?>
  <script type="text/javascript">
    alert('Dadus rai no publika ho susesu');
    document.location.href = "missa_fosai.php";
  </script>
<?php
  // }
}
?>

<?php include 'footer.php'; ?>