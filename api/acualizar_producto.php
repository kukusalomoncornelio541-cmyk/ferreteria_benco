<?php
header('Content-Type: application/json');
require '../db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $input['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token CSRF inválido']);
    exit;
}

try {
    if (!isset($input['id_producto'], $input['nombre'], $input['descripcion'], $input['precio'], $input['stock'], $input['stock_minimo'], $input['id_categoria'], $input['id_sucursal'])) {
        throw new Exception('Faltan datos');
    }
    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, stock_minimo = ?, id_categoria = ?, id_sucursal = ? WHERE id_producto = ?");
    $stmt->bind_param("ssdiiiii", $input['nombre'], $input['descripcion'], $input['precio'], $input['stock'], $input['stock_minimo'], $input['id_categoria'], $input['id_sucursal'], $input['id_producto']);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('No se pudo actualizar el producto');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
$conn->close();
?>