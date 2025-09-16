<?php
header('Content-Type: application/json');
require '../db_config.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['id_producto'], $input['nombre'], $input['descripcion'], $input['precio'], $input['stock'])) {
        throw new Exception('Datos inválidos');
    }

    // Verificar CSRF
    $csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf_token)) {
        throw new Exception('Token CSRF inválido');
    }

    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id_producto = ?");
    $stmt->bind_param("ssdii", $input['nombre'], $input['descripcion'], $input['precio'], $input['stock'], $input['id_producto']);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('No se pudo actualizar el producto');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
$conn->close();
?>