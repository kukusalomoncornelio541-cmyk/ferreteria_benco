<?php
$host = 'localhost';
$dbname = 'ferreteria_benco';
$username = 'root';
$password = '';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
} catch (Exception $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>