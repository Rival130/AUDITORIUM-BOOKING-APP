<?php
$server = 'localhost';
$user = 'root';
$password = '';
$database = 'igrej';
$konek = mysqli_connect($server, $user, $password, $database);
if ($konek) {
    echo "";
} else {
    echo "Falla Konekta ba Database";
}
