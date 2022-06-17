<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_kartorio WHERE id_kartorio='$id'");
$data  = mysqli_fetch_array($sqlku);
?>
<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">
        <form method="POST" enctype="multipart/form-data">
      </div>
</section>
<ul class="breadcrumb">
  <li class="breadcrumb-item"><a href="master.php">Home</a></li>
  <li class="breadcrumb-item active">Master
  <li class="breadcrumb-item active">Edit Kartorio</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Kartorio Kona-ba</label>
          <div class="col-sm-10">
            <input type="text" name="txtkrtorioknba" value="<?php echo $data['krtorio_knba'] ?>" class="form-control is-valid" placeholder="Kartorio Kona-ba">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Titulu Kartorio</label>
          <div class="col-sm-10">
            <input type="text" name="txtkrtoriotitulu" value="<?php echo $data['krtorio_titulu'] ?>" class="form-control is-valid" placeholder="#">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Deskrisaun Deklarasun</label>
          <div class="col-sm-10">
            <textarea class="ckeditor" id="ckedtor" name="txtdeskrisaun" required><?php echo $data['krtorio_deskrisaun']; ?></textarea>
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Folin</label>
          <div class="col-sm-10">
            <input type="number" name="kuantidade" value="<?php echo $data['folin'] ?>" class="form-control is-valid">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">NARAN EDITOR KA PUBLIKADOR</label>
          <div class="col-sm-10">
            <input type="text" name="txtuser" value="<?php echo $data['user'] ?>" class="form-control is-valid" placeholder="Naran Editor ne'ebe publika! ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Horas Atendimento</label>
          <div class="col-sm-10">
            <input type="text" name="txtatend" value="<?php echo $data['h_atend'] ?>" class="form-control is-valid" placeholder="Horas Atendimento ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label" hidden="">Padre Paroco</label>
          <div class="col-sm-10">
            <input type="text" name="txtpadre" hidden="" value="<?php echo $data['pdre_prco'] ?>" class="form-control is-valid" placeholder="Padre Paroco's Naran!">
          </div>
        </div>
        <!-- <div class="form-group row has-success">
                      <label hidden="" class="col-sm-2 form-control-label">PROJECT FILE</label>
                      <div class="col-sm-10">
                        <input type="file" hidden="" name="txtgambar" class="form-control is-valid" value="<?php echo $data['gambar'] ?>" placeholder="Status Berita">
                      </div>
                  </div> -->

        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE KARTORIO">
      </div>
    </div>
  </div>
</section>
</form>
<?php
if (isset($_POST["btnedit"])) {
  $txtkrtorioknba = $_POST['txtkrtorioknba'];
  $txtkrtoriotitulu = $_POST['txtkrtoriotitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $kuantidade = $_POST['kuantidade'];
  $txtuser = $_POST['txtuser'];
  $txtatend = $_POST['txtatend'];
  $txtpadre = $_POST['txtpadre'];

  // $nama_file   = $_FILES['txtgambar']['name'];
  // $lokasi_file = $_FILES['txtgambar']['tmp_name'];
  $edit = mysqli_query($konek, "UPDATE  tbla_kartorio SET krtorio_knba='$txtkrtorioknba',krtorio_titulu='$txtkrtoriotitulu',krtorio_deskrisaun='$txtdeskrisaun',folin='$kuantidade',user='$txtuser',h_atend='$txtatend',pdre_prco='$txtpadre' WHERE id_kartorio='$id'");
  if ($edit) {
    // if(!empty($lokasi_file)){
    // move_uploaded_file($lokasi_file, "project/$nama_file");

?>

    <script type="text/javascript">
      document.location.href = "kartorio_fosai.php";
    </script>
<?php
  } else {
    echo "Akontese Erro!SSSS";
  }
  // }
}
?>

<?php include 'footer.php'; ?>