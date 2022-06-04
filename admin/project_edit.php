<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_orario WHERE id_orario='$id'");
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
  <li class="breadcrumb-item active">Edit Orario</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">LORON</label>
          <div class="col-sm-10">
            <input type="text" name="txtloron" value="<?php echo $data['orario_loron'] ?>" class="form-control is-valid" placeholder="Orario iha loron">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">TITULU</label>
          <div class="col-sm-10">
            <input type="text" name="txttitulu" value="<?php echo $data['titulu'] ?>" class="form-control is-valid" placeholder="#">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">DESKRISAUN ORARIO</label>
          <div class="col-sm-10">
            <textarea class="form-control" id="alamat" placeholder="Konten" name="txtdeskrisaun" required><?php echo $data['deskrisaun']; ?></textarea>
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">DATA PUBLIKA</label>
          <div class="col-sm-10">
            <input type="date" name="txtdata" value="<?php echo $data['data_publika'] ?>" class="form-control is-valid">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">NARAN EDITOR KA PUBLIKADOR</label>
          <div class="col-sm-10">
            <input type="text" name="txtuser" value="<?php echo $data['user'] ?>" class="form-control is-valid" placeholder="Naran ne'ebe publika orario ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label" hidden="">STATUS</label>
          <div class="col-sm-10">
            <input type="text" name="txtstatus" hidden="" value="<?php echo $data['status'] ?>" class="form-control is-valid" placeholder="Status orario">
          </div>
        </div>
        <!-- <div class="form-group row has-success">
                      <label hidden="" class="col-sm-2 form-control-label">PROJECT FILE</label>
                      <div class="col-sm-10">
                        <input type="file" hidden="" name="txtgambar" class="form-control is-valid" value="<?php echo $data['gambar'] ?>" placeholder="Status Berita">
                      </div>
                  </div> -->

        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE ORARIO">
      </div>
    </div>
  </div>
</section>
</form>
<?php
if (isset($_POST["btnedit"])) {
  $txtloron = $_POST['txtloron'];
  $txttitulu = $_POST['txttitulu'];
  $txtdeskrisaun = $_POST['txtdeskrisaun'];
  $txtdata = $_POST['txtdata'];
  $txtuser = $_POST['txtuser'];
  $txtstatus = $_POST['txtstatus'];

  // $nama_file   = $_FILES['txtgambar']['name'];
  // $lokasi_file = $_FILES['txtgambar']['tmp_name'];
  $edit = mysqli_query($konek, "UPDATE  tbla_orario SET orario_loron='$txtloron',titulu='$txttitulu',deskrisaun='$txtdeskrisaun',data_publika='$txtdata',user='$txtuser',status='$txtstatus' WHERE id_orario='$id'");
  if ($edit) {
    // if(!empty($lokasi_file)){
    // move_uploaded_file($lokasi_file, "project/$nama_file");

?>

    <script type="text/javascript">
      document.location.href = "project_tampil.php";
    </script>
<?php
  } else {
    echo "Akontese Erro!SSSS";
  }
  // }
}
?>

<?php include 'footer.php'; ?>