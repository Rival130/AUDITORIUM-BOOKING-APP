<?php include '../koneksaun.php';
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Panel Administrator Igreja Motael </title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="all,follow">
  <!-- <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css"> -->
  <link rel="stylesheet" href="css/style.css">

  <!-- <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/fontastic.css">
    <link rel="stylesheet" href="css/grasp_mobile_progress_circle-1.0.0.min.css">
    <link rel="stylesheet" href="vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="css/style.default.css" id="theme-stylesheet">
    <link rel="stylesheet" href="css/custom.css">
  <link rel="shortcut icon" href="img/icon.png"> -->

  <!-- Tweaks for older IEs-->

  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
  <!-- <link rel="stylesheet" href="../style.css"> -->
</head>

<body>

  <header>
    <img src="../img/logo.png" alt="logo">
    <h2 class="dash-title">Admin Workspace</h2>
  </header>

  <nav class="myNav">
    <!-- <div>
      <a id="toggle-btn" href="#" class="menu-btn">
        <i class="icon-bars"></i>
      </a>
      <a href="master.php" class="navbar-brand">
        <strong class="text-primary">Igreja Motael</strong>
      </a>
    </div> -->

    <span class="navbar-span"></span>

    <div class="toggle-button">
      <img src="../img/toggle-button.png" alt="toggle">
    </div>

    <div class="logout">
      <ul>
        <!-- <li><a id="messages" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link">Setting</a></li> -->
        <li><a href="logout.php">Log Out</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <aside class="side-navbar">
      <div class="side-navbar-wrapper">

        <!-- <div class="">
          <div class="sidenav-header-inner text-center"><img src="img/progremmer.png" alt="person" class="img-fluid rounded-circle">
            <h2 class="h5">Admin</h2><span>MOTAEL</span>
          </div>
          <div class="sidenav-header-logo"><a href="master.php" class="brand-small text-center"> <strong>I</strong><strong class="text-primary">M</strong></a></div>
        </div> -->

        <div class="main-menu">
          <h5 class="sidenav-heading">Panela</h5>

          <ul id="side-main-menu" class="side-menu">
            <li><a href="master.php">Inisiu</a></li>

            <li>
              <a class="accordion">Mr. Admin</a>
              <ul class="panel">
                <li><a href="avizu_aum.php">Aumenta Avizu </a></li>
                <li><a href="avizu_fosai.php">Lista Avizu</a></li>
                <li><a href="missa_aum.php">Aumenta Aktividade Missa</a></li>
                <li><a href="missa_fosai.php">Lista Aktividade Missa</a></li>
                <li><a href="kartorio_amnta.php">Aumenta Aktividade Kartorio</a></li>
                <li><a href="kartorio_fosai.php">Lista Aktividade Kartorio</a></li>
                <li><a href="padre_aum.php">Aumenta Padre</a></li>
                <li><a href="padre_fosai.php">Lista Padre</a></li>

                <!-- <li><a href="folio_add.php">Input Galeri</a></li>
                <li><a href="folio_tampil.php">Daftar Galeri</a></li>
                <li><a href="video_add.php">Input Video</a></li>
                <li><a href="video_tampil.php">Daftar Video</a></li> -->
              </ul>
            </li>

            <li>
              <a class="accordion">Mensagem</a>
              <ul class="panel">
                <li><a href="fosai_mensagem.php">Mensagem Tama</a></li>
                <li><a href="fosai_mensagem_lee.php">Mensagem Le'e Ona</a></li>
              </ul>
            </li>

          </ul>
        </div>
      </div>
    </aside>

    <script src="../main.js"></script>
    <!-- <script src="../accordion.js"></script> -->
    <script src="mainacc.js"></script>

    <!-- <header class="">
      <nav class="">
        <div class="">
          <div class="">

            <div class=""><a id="toggle-btn" href="#" class=""><i class="icon-bars"> </i></a><a href="master.php" class="">
                <div class=""><span></span><strong class="text-primary">Igreja Motael</strong></div>
              </a>
            </div>

            <ul class="">
              <li class="nav-item dropdown"> <a id="notifications" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link"><i class="fa fa-bell"></i><span class="badge badge-warning">12</span></a>
                  <ul aria-labelledby="notifications" class="dropdown-menu">
                    <li><a rel="nofollow" href="#" class="dropdown-item"> 
                        <div class="notification d-flex justify-content-between">
                          <div class="notification-content"><i class="fa fa-envelope"></i>You have 6 new messages </div>
                          <div class="notification-time"><small>4 minutes ago</small></div>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item"> 
                        <div class="notification d-flex justify-content-between">
                          <div class="notification-content"><i class="fa fa-twitter"></i>You have 2 followers</div>
                          <div class="notification-time"><small>4 minutes ago</small></div>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item"> 
                        <div class="notification d-flex justify-content-between">
                          <div class="notification-content"><i class="fa fa-upload"></i>Server Rebooted</div>
                          <div class="notification-time"><small>4 minutes ago</small></div>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item"> 
                        <div class="notification d-flex justify-content-between">
                          <div class="notification-content"><i class="fa fa-twitter"></i>You have 2 followers</div>
                          <div class="notification-time"><small>10 minutes ago</small></div>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item all-notifications text-center"> <strong> <i class="fa fa-bell"></i>view all notifications</strong></a></li>
                  </ul>
              </li>

              <li class=""><a id="messages" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link"><i class="fa fa-envelope"></i><span class="badge badge-info">Setting</span></a>
                
                <ul aria-labelledby="notifications" class="dropdown-menu">
                  <li><a rel="nofollow" href="#" class="dropdown-item d-flex">
                      <div class=""> <img src="img/progremmer.png" alt="..." class="img-fluid rounded-circle"></div>
                      <div class="">
                        <h3 class="h5">Troka Profile Login</h3><span></span><small>Troka Profile</small>
                      </div>
                    </a>
                  </li>

                  <li>
                    <a rel="nofollow" href="#" class="dropdown-item d-flex">
                      <div class="msg-profile"> <img src="img/progremmer.png" alt="..." class="img-fluid rounded-circle"></div>
                      <div class="msg-body">
                        <h3 class="h5">Update Profile</h3><span></span><small>Troka Profile</small>
                      </div>
                    </a>
                  </li>

                  <li>
                    <a rel="nofollow" href="#" class="dropdown-item d-flex">
                      <div class="msg-profile"> <img src="img/progremmer.png" alt="..." class="img-fluid rounded-circle"></div>
                      <div class="msg-body">
                        <h3 class="h5">Update Profil</h3><span></span><small>Troka Profile</small>
                      </div>
                    </a>
                  </li>

                   <li><a rel="nofollow" href="#" class="dropdown-item d-flex"> 
                        <div class="msg-profile"> <img src="img/avatar-2.jpg" alt="..." class="img-fluid rounded-circle"></div>
                        <div class="msg-body">
                          <h3 class="h5">Frank Williams</h3><span>sent you a direct message</span><small>3 days ago at 7:58 pm - 10.06.2014</small>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item d-flex"> 
                        <div class="msg-profile"> <img src="img/avatar-3.jpg" alt="..." class="img-fluid rounded-circle"></div>
                        <div class="msg-body">
                          <h3 class="h5">Ashley Wood</h3><span>sent you a direct message</span><small>3 days ago at 7:58 pm - 10.06.2014</small>
                        </div></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item all-notifications text-center"> <strong> <i class="fa fa-envelope"></i>Read all messages    </strong></a></li>
                </ul>
              </li>

               <li class="nav-item dropdown"><a id="languages" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link language dropdown-toggle"><img src="img/flags/16/GB.png" alt="English"><span class="d-none d-sm-inline-block">English</span></a>
                  <ul aria-labelledby="languages" class="dropdown-menu">
                    <li><a rel="nofollow" href="#" class="dropdown-item"> <img src="img/flags/16/DE.png" alt="English" class="mr-2"><span>German</span></a></li>
                    <li><a rel="nofollow" href="#" class="dropdown-item"> <img src="img/flags/16/FR.png" alt="English" class="mr-2"><span>French                                                         </span></a></li>
                  </ul>
              </li>

              
              <li class=""><a href="logout.php" class=""> <span class="">SAI</span><i class="fa fa-sign-out"></i></a></li>
            </ul>

          </div>
        </div>
      </nav>
    </header> -->

    <!-- CODING UNTUK MODAL -->
    <!-- <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#myModal">
  Launch demo modal
</button>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Modal title</h4>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div> -->