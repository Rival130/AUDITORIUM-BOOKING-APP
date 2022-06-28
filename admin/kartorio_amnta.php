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

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Kartorio Kona-ba</label>
      <div class="col-sm-10">
        <!-- <input type="text" name="txtkrtorioknba" class="form-control is-valid" placeholder="Kartorio Kona-ba saida?"> -->
        <td><select name="txtkrtorioknba" placeholder="Kartorio Kona-ba saida?">
            <option>---</option>
            <option>DEKLARASAUN/REKERIMENTU</option>
            <option>SERTIDAUN BATISMU</option>
            <option>SERTIDAUN OBITU</option>
            <option>REJISTRASAUN MISSA</option>
          </select>
      </div>
    </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Titulu Kartorio</label>
      <div class="col-sm-10">
        <!-- <input type="text" name="txtkrtoriotitulu" class="form-control is-valid" placeholder=""> -->
        <td><select name="txtkrtoriotitulu" placeholder="">
            <option>---</option>
            <option>ATU HALO KA TRATA DEKLARASAUN/REKERIMENTU</option>
            <option>ATU HALO KA TRATA SERTIDAUN BATISMU</option>
            <option>ATU HALO KA TRATA SERTIDAUN OBITU</option>
            <option>ATU HALO REJISTRASAUN MISSA</option>
          </select>
      </div>
    </div>

      <div class="form-group row has-success">
        <label class="col-sm-2 form-control-label"> DATA PUBLIKA</label>
        <div class="col-sm-10">
          <input type="date" name="txtdata" class="form-control is-valid">
        </div>
      </div>

    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">DESKRISAUN DEKLARASAUN</label>
      <div class="col-sm-10">
        <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun"></textarea>
      </div>
    </div>

    <!-- <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Folin</label>
      <div class="col-sm-10">
        <input type="number" name="kuantidade" class="form-control is-valid">
      </div>
    </div> -->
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
      <label class="col-sm-2 form-control-label">Horas Atendimento</label>
      <div class="col-sm-10">
        <input type="text" name="txtatend" class="form-control is-valid" placeholder="Horas Atendimento ">
      </div>
    </div>
    </div>
    <div class="form-group row has-success">
      <label class="col-sm-2 form-control-label">Padre Paroco</label>
      <div class="col-sm-10">
        <!-- <input type="text" name="txtpadre" value="" class="form-control is-valid" placeholder="Padre Paroco's naran"> -->
        <td><select name="txtpadre">
            <option>---</option>
            <?php
            $query = mysqli_query($konek, "SELECT * FROM tbla_padre WHERE pdre_kategoria='Padre Paroco' ") or die(mysqli_error($konek));
            while ($data = mysqli_fetch_array($query)) {
              echo "<option value=$data[id_padre]> $data[naran_padre] </option>";
            }
            ?>

          </select>
      </div>
    </div>
    <!-- <div class="form-group row has-success">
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
  $txtkrtorioknba = $_POST['txtkrtorioknba'];
  $txtkrtoriotitulu = $_POST['txtkrtoriotitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  // $kuantidade = $_POST['kuantidade'];
  $txtuser = $_POST['txtuser'];
  $txtatend = $_POST['txtatend'];
  $txtpadre = $_POST['txtpadre'];
  // $nama_file   = $_FILES['txtgambar']['name'];
  // $lokasi_file = $_FILES['txtgambar']['tmp_name'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_kartorio (krtorio_knba,krtorio_titulu,krtorio_deskrisaun,data_publika,user,h_atend,id_padre) VALUES ('$txtkrtorioknba','$txtkrtoriotitulu','$txtdeskrisaun','$txtdata','$txtuser','$txtatend','$txtpadre')");
  if (!empty($lokasi_file)) {
    move_uploaded_file($lokasi_file, "project/$nama_file");
    echo "Data Berhasil di simpan";
?>
    <script type="text/javascript">
      alert('Dadus rai no publika ho susesu');
      document.location.href = "kartorio_fosai.php";
    </script>
<?php
  }
}
?>

<?php
include 'footer.php';
?>