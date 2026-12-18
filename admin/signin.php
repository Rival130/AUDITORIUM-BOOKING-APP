<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Sign Up &mdash; Auditorium Booking</title>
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
            <li><a href="index.php" class="nav-cta">Fila</a></li>
          </ul>
        </div>
      </nav>
    </header>

    <main class="auth-page">
      <div class="auth-card">
        <div class="logo-logo">
          <img src="../img/fect.png" alt="FECT">
          <img src="../img/logofect.png" alt="FECT Logo">
        </div>

        <div class="logo-sistema">
          <img src="../img/logobooking.png" alt="Auditorium Booking System">
        </div>

        <div class="auth-header">
          <h1>Create Account</h1>
          <p>Register to request auditorium bookings</p>
        </div>

        <div class="form-login">
          <form action="signup.php" method="POST">
            <div class="field-group">
              <label for="login-username">Username</label>
              <input id="login-username" type="text" name="txtusername" required data-msg="Please enter your username" placeholder="Choose a username" autocomplete="username">
            </div>

            <div class="field-group">
              <label for="login-email">E-mail</label>
              <input id="login-email" type="email" name="txtemail" required data-msg="Please enter your email" placeholder="you@example.com" autocomplete="email">
            </div>

            <div class="field-group">
              <label for="login-password">Password</label>
              <input id="login-password" type="password" name="txtpassword" required data-msg="Please enter your password" placeholder="Create a password" autocomplete="new-password">
            </div>

            <div class="buttons">
              <button type="submit" name="btnrai">Sign In</button>
            </div>

            <div class="signin">
              <p>Already have an account? <a href="index.php">Log In here</a></p>
            </div>
          </form>
        </div>
      </div>
    </main>

    <footer class="footer">
      <p>&copy; 2024 Departamento Engenharia Informatica &mdash; FECT Auditorium Booking System</p>
    </footer>
  </body>
</html>
