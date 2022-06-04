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
  <li class="breadcrumb-item active">Master
  <li class="breadcrumb-item active"> Publika Avizu</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">LORON</label>
          <div class="col-sm-10">
            <input type="text" name="txtloron" class="form-control is-valid" placeholder="Loron Avizu">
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
          <label class="col-sm-2 form-control-label">USER</label>
          <div class="col-sm-10">
            <input type="text" name="txtuser" class="form-control is-valid" placeholder="Naran Publika ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">STATUS</label>
          <div class="col-sm-10">
            <input type="text" name="txtstatus" class="form-control is-valid" placeholder="Status Avizu">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">FIGURA</label>
          <div class="col-sm-10">
            <input type="file" name="txtfigura" class="form-control is-valid" placeholder="#">
          </div>
        </div>

        <input type="submit" name="btnsimpan" class="btn btn-primary" value="PUBLIKA AVIZU">
      </div>
    </div>
  </div>
</section>
</form>




<?php
if (isset($_POST["btnsimpan"])) {
  $txtloron = $_POST['txtloron'];
  // $txtkategori =$_POST['txtkategori'];
  $txttitulu = $_POST['txttitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  $txtuser = $_POST['txtuser'];
  $txtstatus = $_POST['txtstatus'];
  $nama_file   = $_FILES['txtfigura']['name'];
  $lokasi_file = $_FILES['txtfigura']['tmp_name'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_avizu (loron,titulu_avizu,deskrisaun_avizu,data_publika,user,status,figura) VALUES ('$txtloron','$txttitulu','$txtdeskrisaun','$txtdata','$txtuser','$txtstatus','$nama_file')");
  if (!empty($lokasi_file)) {
    move_uploaded_file($lokasi_file, "../img/blog/$nama_file");
    echo "Dadus rai no publika ho susesu";
?>
    <script type="text/javascript">
      alert('Ita boot nia dadus rai no publika ho susesu');
      document.location.href = "blog_add.php";
    </script>
<?php
  }
}
?>






<?php include 'footer.php'; ?>