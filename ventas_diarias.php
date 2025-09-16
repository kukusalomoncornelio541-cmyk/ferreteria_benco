<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Acceso denegado']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $data['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token CSRF inválido']);
    exit;
}

$monto = $data['monto'] ?? 0;
$descripcion = $data['descripcion'] ?? '';

if (!is_numeric($monto) || $monto <= 0) {
    echo json_encode(['success' => false, 'error' => 'Monto inválido']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO ventas_diarias (monto, descripcion, fecha, id_usuario) 
                           VALUES (?, ?, NOW(), ?)");
    $stmt->bind_param("dsi", $monto, $descripcion, $_SESSION['user_id']);
    $stmt->execute();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    error_log("Error en ventas_diarias: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
$conn->close();
?>