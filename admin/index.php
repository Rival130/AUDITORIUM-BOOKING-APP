<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="../style.css">
    <title>LOGIN ADMIN</title>
  </head>

  <body>
    <header>
      <nav class="navbar">
          <div class="logo">
              <a href="../index.php">Fila</a>
          </div>
      </nav>
    </header>

    <div class="login">
      <div class="logo-sistema">
        <img src="../img/logobooking.png" alt="">
      </div>

      <div class="form-login">
          <form  action="login.php" method="POST">
            <!-- <label for="login-username">Username</label> -->
            <input id="login-username" type="text" name="txtusername" required data-msg="Please enter your username" placeholder="Username">

            <!-- <label for="login-password">Password</label> -->
            <input id="login-password" type="password" name="txtpassword" required data-msg="Please enter your password" placeholder="Password">

            <div class="buttons">
              <button type="submit" name="btnlogin">Log In</button>
              <!-- <button><a href="../index.php">Back</a></button> -->
            </div>

            <div class="signin">
              <p>Don't have an account?</p>
              <a href="signin.php">Sign In here</a>
            </div>
          </form>
      </div>
    </div>

    <script src="../main.js"></script>
    <script src="../accordion.js"></script>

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