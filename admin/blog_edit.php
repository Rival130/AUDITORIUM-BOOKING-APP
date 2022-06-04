<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_avizu WHERE id_avizu='$id'");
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
  <li class="breadcrumb-item active">Edit avizu</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">LORON</label>
          <div class="col-sm-10">
            <input type="text" name="txtloron" value="<?php echo $data['loron'] ?>" class="form-control is-valid" placeholder="Kategori Berita">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">TITULU</label>
          <div class="col-sm-10">
            <input type="text" name="txttitulu" value="<?php echo $data['titulu_avizu'] ?>" class="form-control is-valid" placeholder="JUDUL NEWS / ARTIKEL">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">DESKRISAUN</label>
          <div class="col-sm-10">
            <textarea class="form-control" id="alamat" placeholder="deskrisaun" name="txtdeskrisaun" required><?php echo $data['deskrisaun_avizu']; ?></textarea>
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">DATA PUBLIKA</label>
          <div class="col-sm-10">
            <input type="date" name="txtdata" value="<?php echo $data['data_publika'] ?>" class="form-control is-valid">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">USER</label>
          <div class="col-sm-10">
            <input type="text" name="txtuser" value="<?php echo $data['user'] ?>" class="form-control is-valid" placeholder="Nama Posting ">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">STATUS</label>
          <div class="col-sm-10">
            <input type="text" name="txtstatus" value="<?php echo $data['status'] ?>" class="form-control is-valid" placeholder="Status Berita">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">FIGURA</label>
          <div class="col-sm-10">
            <input type="file" name="txtfigura" class="form-control is-valid" value="<?php echo $data['figura'] ?>" placeholder="Status Berita">
          </div>
        </div>

        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE BLOG">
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

  $nama_file   = $_FILES['txtfigura']['name'];
  $lokasi_file = $_FILES['txtfigura']['tmp_name'];
  $edit = mysqli_query($konek, "UPDATE  tbla_avizu SET loron='$txtloron',titulu_avizu='$txttitulu',deskrisaun_avizu='$txtdeskrisaun',data_publika='$txtdata',user='$txtuser',status='$txtstatus',figura='$nama_file' WHERE id_avizu='$id'");
  if ($edit) {
    if (!empty($lokasi_file)) {
      move_uploaded_file($lokasi_file, "../img/blog/$nama_file");

?>

      <script type="text/javascript">
        document.location.href = "blog_tampil.php";
      </script>
<?php
    } else {
      echo "Iha Problema iha ita nia Coding";
    }
  }
}
?>

<?php include 'footer.php'; ?>