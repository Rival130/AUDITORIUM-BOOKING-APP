<?php
    session_start();
    require '../koneksaun.php';
    include 'head.php';
?>

    <body>
    <?php
        include 'navbar.php';
    ?>
        <section class="main">
            <h3 class="profile-h3">My Profile</h3>
            
<?php
  $username = $_SESSION['username'];

  $sql = "SELECT * FROM user WHERE username = '$username'";
  $result = mysqli_query($konek, $sql);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    echo '<section class="detail">
      <table class="detail-table" border="0">
        <tr>
          <td>Name</td>
          <td>:</td>
          <td>', $row["username"], '</td>
        </tr>

        <tr>
          <td>Location</td>
          <td>:</td>
          <td>', $row["email"], '</td>
        </tr>
      </table>
    </section>';
  } else {
    echo "The user does not exist";
  }
?>
            <form class="profile">
                <div class="buttons">
                    <button><a href="booking-page.php">Book Now</a></button>
                </div>
            </form>

            <div class="back">
                <a href="home.php" style="text-decoration: none;">Fila</a>
            </div>
        </section>
    </body>
</html>