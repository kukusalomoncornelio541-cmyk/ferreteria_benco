<?php
$host = 'localhost';
$dbname = 'ferreteria_benco';
$username = 'root';
$password = '';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception("Conexión fallida: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    http_response_code(500);
    die(json_encode(['success' => false, 'error' => "Error de conexión: " . $e->getMessage()]));
}
?>