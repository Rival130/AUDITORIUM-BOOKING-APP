<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$server = 'localhost';
$username = 'root';
$password = '';
$database = 'auditorium';

try {
    $konek = new mysqli($server, $username, $password, $database);
    $konek->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The service is temporarily unavailable.');
}
