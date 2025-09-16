<?php
header('Content-Type: application/json');
require '../db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';

if (empty($fecha_inicio) || empty($fecha_fin)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Fechas inválidas']);
    exit;
}

try {
    $sql = "SELECT DATE(fecha_venta) AS fecha, SUM(total) AS total 
            FROM ventas 
            WHERE fecha_venta BETWEEN ? AND ? 
            GROUP BY DATE(fecha_venta) 
            ORDER BY fecha_venta";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    }
    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $result]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>