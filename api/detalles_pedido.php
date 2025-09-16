<?php
header('Content-Type: application/json');
require '../db_config.php';

if (!isset($_GET['id_pedido'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID de pedido no proporcionado']);
    exit;
}

$id_pedido = intval($_GET['id_pedido']);
try {
    $sql = "SELECT p.id_pedido, u.nombre AS cliente, p.total, p.fecha_pedido, p.metodo_pago, p.metodo_envio, p.direccion_envio 
            FROM pedidos p 
            JOIN usuarios u ON p.id_usuario = u.id_usuario 
            WHERE p.id_pedido = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    }
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();

    if (!$pedido) {
        throw new Exception("Pedido no encontrado");
    }

    $sql = "SELECT dv.cantidad, dv.precio_unitario, pr.nombre 
            FROM detalle_ventas dv 
            JOIN ventas v ON dv.id_venta = v.id_venta 
            JOIN productos pr ON dv.id_producto = pr.id_producto 
            WHERE v.id_pedido_online = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta de detalles: " . $conn->error);
    }
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $html = "<p><strong>Pedido ID:</strong> {$pedido['id_pedido']}</p>";
    $html .= "<p><strong>Cliente:</strong> " . htmlspecialchars($pedido['cliente']) . "</p>";
    $html .= "<p><strong>Fecha:</strong> " . date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) . "</p>";
    $html .= "<p><strong>Método de Pago:</strong> " . htmlspecialchars($pedido['metodo_pago']) . "</p>";
    $html .= "<p><strong>Envío:</strong> " . ($pedido['metodo_envio'] === 'domicilio' ? htmlspecialchars($pedido['direccion_envio']) : 'Recogida en tienda') . "</p>";
    $html .= "<p><strong>Productos:</strong></p><ul>";
    foreach ($detalles as $detalle) {
        $html .= "<li>" . htmlspecialchars($detalle['nombre']) . " (" . $detalle['cantidad'] . " x " . number_format($detalle['precio_unitario'], 2) . " CFA)</li>";
    }
    $html .= "</ul>";
    $html .= "<p><strong>Total:</strong> " . number_format($pedido['total'], 2) . " CFA</p>";

    echo json_encode(['success' => true, 'html' => $html]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>