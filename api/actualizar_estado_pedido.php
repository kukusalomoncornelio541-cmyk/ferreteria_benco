<?php
header('Content-Type: application/json');
require '../db_config.php';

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

try {
    if (!isset($data['id_pedido'], $data['estado'])) {
        throw new Exception('Faltan datos');
    }
    $id_pedido = intval($data['id_pedido']);
    $estado = $data['estado'];
    if (!in_array($estado, ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'])) {
        throw new Exception('Estado inválido');
    }
    $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
    $stmt->bind_param("si", $estado, $id_pedido);
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('No se pudo actualizar el estado');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
$conn->close();
?>