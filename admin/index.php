<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/style.css">
    <title>LOGIN ADMIN</title>
  </head>

  <body>
    <div class="form-login">
      <img src="../img/logo.png" alt="">
      <h2>AREA LOGIN</h2>
        <form  action="login.php" method="POST">
          <label for="login-username">Username</label>
          <input id="login-username" type="text" name="txtusername" required data-msg="Please enter your username">

          <label for="login-password">Password</label>
          <input id="login-password" type="password" name="txtpassword" required data-msg="Please enter your password">

          <div class="buttons">
            <button type="submit" name="btnlogin">Log In</button>
            <button><a href="../index.php">Back</a></button>
          </div>
        </form>
    </div>

      <!-- <div class="form-login">
        <table action="login.php" method="POST">
          <tr><td><h2>LOGIN</h2></td></tr>

          <tr>
            <td><label for="login-username">Username</label></td>
            <td><input id="login-username" type="text" name="txtusername" required data-msg="Please enter your username"></td>
          </tr>

          <tr>
            <td><label for="login-password">Password</label></td>
            <td> <input id="login-password" type="password" name="txtpassword" required data-msg="Please enter your password"></td>
          </tr>

          <tr><td><button type="submit" name="btnlogin">LOGIN</button></td></tr>

          <tr><h5><a href="../index.php">Back</a></h5></tr>
        </table>
      </div> -->

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/popper.js/umd/popper.min.js"> </script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/grasp_mobile_progress_circle-1.0.0.min.js"></script>
    <script src="vendor/jquery.cookie/jquery.cookie.js"> </script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>

    <script src="js/front.js"></script>
  </body>
</html>