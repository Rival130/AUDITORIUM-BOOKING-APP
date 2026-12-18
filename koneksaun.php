<?php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'auditorium';
$konek = mysqli_connect($server, $username, $password, $database);
if ($konek) {
    echo "";
} else {
    echo "Falla Konekta ba Database";
}
