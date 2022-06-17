<?php
include 'header.php'; ?>
<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">
        <form method="POST" enctype="multipart/form-data">
      </div>
</section>
<ul class="breadcrumb">
  <li class="breadcrumb-item"><a href="master.php">Home</a></li>
  <li class="breadcrumb-item active">Mr. Admin
  <li class="breadcrumb-item active"> Aumenta Aktividade</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Kartorio Kona-ba</label>
          <div class="col-sm-10">
            <input type="text" name="txtkrtorioknba" class="form-control is-valid" placeholder="Kartorio Kona-ba saida?">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Titulu Kartorio</label>
          <div class="col-sm-10">
            <input type="text" name="txtkrtoriotitulu" class="form-control is-valid" placeholder="">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Deskrisaun Deklarasun</label>
          <div class="col-sm-10">
            <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun"></textarea>
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label"> DATA PUBLIKA</label>
          <div class="col-sm-10">
            <input type="date" name="txtdata" class="form-control is-valid">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Folin</label>
          <div class="col-sm-10">
            <input type="number" name="kuantidade" class="form-control is-valid">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Naran Husi Editor</label>
          <div class="col-sm-10">
            <input type="text" name="txtuser" value="" class="form-control is-valid" placeholder="Naran Editor Ne'ebe Publika ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Horas Atendimento</label>
          <div class="col-sm-10">
            <input type="text" name="txtatend" value="" class="form-control is-valid" placeholder="Horas Atendimento ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Padre Paroco</label>
          <div class="col-sm-10">
            <input type="text" name="txtpadre" value="" class="form-control is-valid" placeholder="Padre Paroco's naran">
          </div>
        </div>
        <!--   <div class="form-group row has-success">
                      <label class="col-sm-2 form-control-label">Gambar </label>
                      <div class="col-sm-10">
                        <input type="file" name="txtgambar" class="form-control is-valid" placeholder="Status Berita">
                      </div>
                  </div> -->

        <input type="submit" name="btnrai" class="btn btn-primary" value="RAI AKTIVIDADE">
      </div>
    </div>
  </div>
</section>
</form>
<?php
if (isset($_POST["btnrai"])) {
  $txtkrtorioknba = $_POST['txtkrtorioknba'];
  $txtkrtoriotitulu = $_POST['txtkrtoriotitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  $kuantidade = $_POST['kuantidade'];
  $txtuser = $_POST['txtuser'];
  $txtatend = $_POST['txtatend'];
  $txtpadre = $_POST['txtpadre'];
  // $nama_file   = $_FILES['txtgambar']['name'];
  // $lokasi_file = $_FILES['txtgambar']['tmp_name'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_kartorio (krtorio_knba,krtorio_titulu,krtorio_deskrisaun,data_publika,folin,user,h_atend,pdre_prco) VALUES ('$txtkrtorioknba','$txtkrtoriotitulu','$txtdeskrisaun','$txtdata','$kuantidade','$txtuser','$txtatend','$txtpadre')");
  // //       if(!empty($lokasi_file)){
  // // move_uploaded_file($lokasi_file, "project/$nama_file");
  // echo "Data Berhasil di simpan";
?>
  <script type="text/javascript">
    alert('Dadus rai no publika ho susesu');
    document.location.href = "kartorio_fosai.php";
  </script>
<?php
  // }
}
?>






<?php include 'footer.php'; ?>