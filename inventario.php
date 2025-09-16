<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Acceso denegado']);
    exit;
}

header('Content-Type: application/json');

try {
    $stmt = $conn->query("SELECT id_producto, nombre, stock, precio FROM productos WHERE activo = 1");
    $productos = $stmt->fetch_all(MYSQLI_ASSOC);
    if (empty($productos)) {
        echo json_encode(['success' => true, 'productos' => [], 'message' => 'No hay productos en el inventario']);
    } else {
        echo json_encode(['success' => true, 'productos' => $productos]);
    }
} catch (Exception $e) {
    error_log("Error en inventario: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error al obtener inventario: ' . $e->getMessage()]);
}
$conn->close();
?>