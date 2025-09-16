<?php
header('Content-Type: application/json');
require '../db_config.php';

try {
    $stmt = $conn->query("SELECT id_sucursal, nombre FROM sucursales WHERE activo = 1");
    $data = $stmt->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['success' => true, 'data' => $data]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
$conn->close();
?>