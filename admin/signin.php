<?php
require_once __DIR__ . '/../security.php';
app_start_session();
if (app_is_authenticated()) {
  header(($_SESSION['nivel'] ?? '') === 'admin' ? 'Location: master.php' : 'Location: ../user/home.php');
  exit;
}
$signupFlash = $_SESSION['signup_message'] ?? null;
unset($_SESSION['signup_message']);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../img/logofect.png?v=20261230-fect">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=20261228-responsive">
    <title>Sign Up &mdash; Auditorium Booking</title>
  </head>

  <body class="login d-flex flex-column min-vh-100">
    <header class="sticky-top">
      <nav class="navbar navbar-dark bg-primary shadow-sm" aria-label="Auth navigation">
        <div class="container">
          <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="../index.php">
            <img src="../img/logobooking.png" alt="FECT Auditorium Logo" height="36" class="bg-white rounded p-1">
            <span>FECT Auditorium</span>
          </a>
          <a href="index.php" class="btn btn-light btn-sm fw-semibold text-primary px-3">Fila</a>
        </div>
      </nav>
    </header>

    <main class="flex-grow-1 d-flex align-items-center py-4 py-sm-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="card border-0 shadow-lg rounded-4">
              <div class="card-body p-4 p-sm-5">
                <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                  <img src="../img/fect.png" alt="FECT" height="40">
                  <img src="../img/logofect.png" alt="FECT Logo" height="40">
                </div>

                <div class="text-center mb-4">
                  <img src="../img/logobooking.png" alt="Auditorium Booking System" height="68" class="mb-2">
                  <h1 class="h4 fw-bold mb-1">Create Account</h1>
                  <p class="text-body-secondary small mb-0">Register to request auditorium bookings</p>
                </div>

                <?php if (is_array($signupFlash)) { ?>
                  <div class="alert alert-<?php echo ($signupFlash['type'] ?? '') === 'success' ? 'success' : 'danger'; ?>" role="status"><?php echo htmlspecialchars((string)($signupFlash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                <?php } ?>

                <form action="signup.php" method="POST">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                  <div class="mb-3">
                    <label for="login-username" class="form-label fw-semibold small">Username</label>
                    <input id="login-username" type="text" class="form-control" name="txtusername" maxlength="100" required data-msg="Please enter your username" placeholder="Choose a username" autocomplete="username">
                  </div>

                  <div class="mb-3">
                    <label for="login-email" class="form-label fw-semibold small">E-mail</label>
                    <input id="login-email" type="email" class="form-control" name="txtemail" maxlength="500" required data-msg="Please enter your email" placeholder="you@example.com" autocomplete="email">
                  </div>

                  <div class="mb-4">
                    <label for="login-password" class="form-label fw-semibold small">Password</label>
                    <input id="login-password" type="password" class="form-control" name="txtpassword" minlength="12" maxlength="500" required data-msg="Please enter your password" placeholder="Create a password" autocomplete="new-password">
                  </div>

                  <button type="submit" name="btnrai" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
                </form>

                <div class="text-center border-top mt-4 pt-3 small text-body-secondary">
                  Already have an account? <a href="index.php" class="fw-semibold text-decoration-none">Log In here</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
      <div class="container">
        <p class="mb-0">&copy; 2024 Departamento Engenharia Informatica &mdash; FECT Auditorium Booking System</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
