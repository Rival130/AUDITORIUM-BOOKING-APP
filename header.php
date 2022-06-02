<?php include 'koneksaun.php'; ?>

    <header>
        <div class="contacts">
            <a href="admin/index.php">
                Log In
            </a>
            <img src="images/admin2.png" alt="admin">
        </div>
        
        <nav class="navbar">
            <div class="logo">
                <img src="img/logo.png" alt="foto">
                <h2>Paroquia St. Antonio Motael</h2>
            </div>
            
            <a class="toggle-button">
                <img src="img/toggle-button.png" alt="png">
            </a>

            <div class="links">
                <ul class="links-order">
                    <li class="active">
                        <a href="index.php" class="main-links">Varanda</a>
                    </li>
                    <li class="active">
                        <a href="#" class="main-links">
                            Administrasaun
                            <img src="img/drop.png" alt="icon">
                        </a>
                        <ul class="dropdown">
                            <li><a href="">Kartoriu</a></li>
                            <li><a href="">Sakristia</a></li>
                            <li><a href="">Katekeze</a></li>
                        </ul>
                    </li>
 
                    <li class="active">
                        <a href="orario.php" class="main-links">Orariu Misa</a>
                    </li>
                    <li class="active">
                        <a href="#" class="main-links">Perfil</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    
    <script src="main.js"></script>