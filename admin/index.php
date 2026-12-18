<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Log In &mdash; Auditorium Booking</title>
  </head>

  <body class="login">
    <header class="site-header">
      <nav class="navbar" aria-label="Auth navigation">
        <a href="../index.php" class="brand">
          <img src="../img/logobooking.png" alt="FECT Auditorium Logo">
          <span>FECT Auditorium</span>
        </a>
        <div class="links" style="display: block; position: static; background: transparent; padding: 0; box-shadow: none; border: none;">
          <ul>
            <li><a href="../index.php" class="nav-cta">Fila</a></li>
          </ul>
        </div>
      </nav>
    </header>

    <main class="auth-page">
      <div class="auth-card">
        <div class="logo-sistema">
          <img src="../img/logobooking.png" alt="Auditorium Booking System">
        </div>

        <div class="auth-header">
          <h1>Welcome Back</h1>
          <p>Sign in to manage or book the FECT Auditorium</p>
        </div>

        <?php if (isset($_GET['mensajen']) && ($_GET['mensajen'] === 'falla' || $_GET['mensajen'] === 'lalos')) { ?>
          <div class="alert alert-error" role="alert">
            Invalid username or password. Please try again.
          </div>
        <?php } ?>

        <div class="form-login">
          <form action="login.php" method="POST">
            <div class="field-group">
              <label for="login-username">Username</label>
              <input id="login-username" type="text" name="txtusername" required data-msg="Please enter your username" placeholder="Enter your username" autocomplete="username">
            </div>

            <div class="field-group">
              <label for="login-password">Password</label>
              <input id="login-password" type="password" name="txtpassword" required data-msg="Please enter your password" placeholder="Enter your password" autocomplete="current-password">
            </div>

            <div class="buttons">
              <button type="submit" name="btnlogin">Log In</button>
            </div>

            <div class="signin">
              <p>Don't have an account? <a href="signin.php">Sign In here</a></p>
            </div>
          </form>
        </div>
      </div>
    </main>

    <footer class="footer">
      <p>&copy; 2024 Departamento Engenharia Informatica &mdash; FECT Auditorium Booking System</p>
    </footer>

    <script src="../main.js"></script>
    <script src="../accordion.js"></script>
  </body>
</html>
