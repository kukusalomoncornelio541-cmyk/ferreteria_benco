<?php
header('Content-Type: application/json');
require '../db_config.php';

if (!isset($_GET['id_venta'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID de venta no proporcionado']);
    exit;
}

$id_venta = intval($_GET['id_venta']);
try {
    // Consultar datos de la venta
    $sql = "SELECT v.id_venta, v.fecha_venta, v.total, c.nombre AS cliente_nombre 
            FROM ventas v 
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
            WHERE v.id_venta = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta de venta: " . $conn->error);
    }
    $stmt->bind_param("i", $id_venta);
    $stmt->execute();
    $venta = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$venta) {
        throw new Exception("Venta no encontrada para el ID: " . $id_venta);
    }

    // Consultar detalles de la venta
    $sql = "SELECT dv.cantidad, dv.precio_unitario, p.nombre 
            FROM detalle_ventas dv 
            JOIN productos p ON dv.id_producto = p.id_producto 
            WHERE dv.id_venta = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta de detalles: " . $conn->error);
    }
    $stmt->bind_param("i", $id_venta);
    $stmt->execute();
    $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Generar HTML para la factura
    $html = "<h3>Factura ID: {$venta['id_venta']}</h3>";
    $html .= "<p><strong>Fecha:</strong> " . date('d/m/Y H:i', strtotime($venta['fecha_venta'])) . "</p>";
    $html .= "<p><strong>Cliente:</strong> " . ($venta['cliente_nombre'] ? htmlspecialchars($venta['cliente_nombre']) : 'Anónimo') . "</p>";
    $html .= "<p><strong>Productos:</strong></p><ul>";
    if (empty($detalles)) {
        $html .= "<li>Sin productos registrados</li>";
    } else {
        foreach ($detalles as $detalle) {
            $html .= "<li>" . htmlspecialchars($detalle['nombre']) . " (" . $detalle['cantidad'] . " x " . number_format($detalle['precio_unitario'], 2) . " CFA)</li>";
        }
    }
    $html .= "</ul>";
    $html .= "<p><strong>Total:</strong> " . number_format($venta['total'], 2) . " CFA</p>";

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