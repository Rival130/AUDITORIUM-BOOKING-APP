<?php
include 'header.php';
$id = base64_decode($_GET["id"]);
$sqlku = mysqli_query($konek, "SELECT * FROM tbla_padre WHERE id_padre='$id'");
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
  <li class="breadcrumb-item active">Padre Edit</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">

        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Naran Kompletu</label>
          <div class="col-sm-10">
            <input type="text" name="txtnaran" value="<?php echo $data['naran_padre'] ?>" class="form-control is-valid" placeholder="Padre's Naran Kompletu">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">Nu'udar Padre</label>
          <div class="col-sm-10">
            <td><select name="txtkategoria">
                <option><?php echo $data['pdre_kategoria'] ?></option>
                <option>Padre Paroco</option>
                <option>Padre Vigario</option>
              </select>
              </select>
          </div>
        </div>
        <input type="submit" name="btnedit" class="btn btn-primary" value="UPDATE ">
      </div>
    </div>
  </div>
</section>
</form>
<?php
if (isset($_POST["btnedit"])) {
  $txtnaran = $_POST['txtnaran'];
  $txtkategoria = $_POST['txtkategoria'];
  $edit = mysqli_query($konek, "UPDATE  tbla_padre SET naran_padre='$txtnaran',pdre_kategoria='$txtkategoria'WHERE id_padre='$id'");
  if ($edit) {
?>

    <script type="text/javascript">
      document.location.href = "padre_fosai.php";
    </script>
<?php
  } else {
    echo "Akontese Erro!SSSS";
  }
  // }
}
?>

<?php include 'footer.php'; ?>