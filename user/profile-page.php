<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

<body>
    <?php
        include 'navbar.php';
    ?>
    <main class="page-body">
        <section class="main">
            <div class="content-card">
                <h3 class="profile-h3">My Profile</h3>
                <p class="section-sub">Your registered account information</p>
                
<?php
  $username = $_SESSION['username'];

  $sql = "SELECT * FROM user WHERE username = '$username'";
  $result = mysqli_query($konek, $sql);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    echo '<section class="detail">
      <table class="detail-table" border="0">
        <tr>
          <td>Username</td>
          <td>:</td>
          <td>', htmlspecialchars($row["username"]), '</td>
        </tr>

        <tr>
          <td>Email</td>
          <td>:</td>
          <td>', htmlspecialchars($row["email"]), '</td>
        </tr>
      </table>
    </section>';
  } else {
    echo '<div class="empty-state"><p>The user does not exist</p></div>';
  }
?>
                <div class="profile">
                    <div class="buttons">
                        <a href="booking-page.php" class="btn" style="width: 100%;">Book Now</a>
                    </div>
                </div>

                <div class="back">
                    <a href="home.php">Fila</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php">Log Out</a></p>
    </footer>
</body>
</html>
