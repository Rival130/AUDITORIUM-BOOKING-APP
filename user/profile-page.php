<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

<body class="d-flex flex-column min-vh-100">
    <?php
        include 'navbar.php';
    ?>
    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="h4 fw-bold text-center mb-1">My Profile</h1>
                            <p class="text-body-secondary small text-center mb-4">Your registered account information</p>
                            
<?php
  $username = $_SESSION['username'];

  $sql = "SELECT * FROM user WHERE username = '$username'";
  $result = mysqli_query($konek, $sql);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    echo '<div class="table-responsive mb-4">
      <table class="table table-borderless align-middle mb-0">
        <tbody>
          <tr class="border-bottom">
            <th scope="row" class="text-body fw-semibold" style="width: 35%;">Username</th>
            <td class="text-body-secondary" style="width: 1rem;">:</td>
            <td class="text-body-secondary">', htmlspecialchars($row["username"]), '</td>
          </tr>

          <tr>
            <th scope="row" class="text-body fw-semibold">Email</th>
            <td class="text-body-secondary">:</td>
            <td class="text-body-secondary">', htmlspecialchars($row["email"]), '</td>
          </tr>
        </tbody>
      </table>
    </div>';
  } else {
    echo '<div class="alert alert-light border text-center py-4 rounded-3 mb-4"><p class="mb-0 text-body-secondary">The user does not exist</p></div>';
  }
?>
                            <a href="booking-page.php" class="btn btn-primary w-100 py-2 fw-semibold">Book Now</a>

                            <div class="text-center mt-3">
                                <a href="home.php" class="btn btn-link text-decoration-none text-body-secondary fw-semibold">Fila</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
        <div class="container">
            <p class="mb-0">&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php" class="text-white fw-semibold text-decoration-none">Log Out</a></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
