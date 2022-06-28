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
  <li class="breadcrumb-item active"> Aumenta Padre</li>
  </li>
</ul>

<section class="statistics">
  <div class="container-fluid">
    <div class="row d-flex">
      <div class="col-lg-12">
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label">NARAN KOMPLETU</label>
          <div class="col-sm-10">
            <input type="text" name="txtpadre" class="form-control is-valid" placeholder="Prense naran">
          </div>
        </div>
        <div class="form-group row has-success">
          <label class="col-sm-2 form-control-label"> Kategoria Nu'udar Padre</label>
          <div class="col-sm-10">
            <!-- <input type="date" name="txtdata" class="form-control is-valid"> -->
            <td><select name="txtkategoria">
                <option>---</option>
                <option>Padre Paroco</option>
                <option>Padre Vigario</option>
              </select>
          </div>
        </div>
        <input type="submit" name="btnrai" class="btn btn-primary" value="RAI AKTIVIDADE">
      </div>
    </div>
  </div>
</section>
</form>
<?php
if (isset($_POST["btnrai"])) {
  $txtpadre = $_POST['txtpadre'];
  $txtkategoria = $_POST['txtkategoria'];
  $simpan = mysqli_query($konek, "INSERT INTO tbla_padre (naran_padre,pdre_kategoria) VALUES ('$txtpadre','$txtkategoria')");

?>
  <script type="text/javascript">
    alert('Dadus rai ho susesu');
    document.location.href = "padre_fosai.php";
  </script>
<?php
  // }
}
?>






<?php include 'footer.php'; ?>