<?php include '../koneksaun.php';
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Page</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="all,follow">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="css/style.css">

  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
  <!-- <link rel="stylesheet" href="../style.css"> -->
</head>

<body>

  <header class="header-dashboard">
    <img src="../img/logobooking.png" alt="logo">
    <h2 class="dash-title">Admin Dashboard</h2>
  </header>

  <nav class="navbar">
    <div class="toggle-button">
      <img src="../img/toggle-button.png" alt="toggle">
    </div>

    <div class="links">
      <ul class="links-order">
        <li class="active"><a href="master.php" class="main-links">Home</a></li>
        <li class="active">
            <a href="#" class="main-links accordion">Admin<img src="../img/drop.png" alt="icon"></a>
            <ul class="dropdown">
              <li><a href="avizu_fosai.php">Lista Eventu</a></li>
              <li><a href="user_fosai.php">Lista User</a></li>
            </ul>
        </li>
        <li class="active"><a href="logout.php" class="main-links">Log Out</a></li>
          </ul>
        </div>
  </nav>

  <main>

    <script src="../main.js"></script>
    <script src="../accordion.js"></script>
    <script src="mainacc.js"></script>