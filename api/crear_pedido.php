<?php
header('Content-Type: application/json');
require '../db_config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token CSRF inválido']);
    exit;
}

try {
    $id_cliente = !empty($_POST['id_cliente']) ? intval($_POST['id_cliente']) : null;
    $sucursal_id = intval($_POST['sucursal_id']);
    $productos = json_decode($_POST['productos'], true);
    $metodo_pago = $_POST['metodo_pago'] ?? 'efectivo';
    $direccion_envio = json_encode(['tipo' => 'recoger', 'detalles' => []]);

    if (empty($productos)) {
        throw new Exception('Debe seleccionar al menos un producto.');
    }

    $conn->begin_transaction();
    $total = 0;

    // Insertar pedido en pedidos_online
    $stmt = $conn->prepare("INSERT INTO pedidos_online (id_cliente, fecha_pedido, estado, direccion_envio, metodo_pago, total) VALUES (?, NOW(), 'pendiente', ?, ?, ?)");
    $stmt->bind_param("issd", $id_cliente, $direccion_envio, $metodo_pago, $total);
    $stmt->execute();
    $id_pedido = $conn->insert_id;

    // Insertar en ventas
    $stmt = $conn->prepare("INSERT INTO ventas (id_cliente, id_usuario, id_pedido_online, fecha_venta, total) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("iiid", $id_cliente, $_SESSION['user_id'], $id_pedido, $total);
    $stmt->execute();
    $id_venta = $conn->insert_id;

    // Procesar productos
    foreach ($productos as $producto) {
        $id_producto = intval($producto['id']);
        $cantidad = intval($producto['cantidad']);
        $stmt = $conn->prepare("SELECT precio, stock FROM productos WHERE id_producto = ?");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $result = $stmt->get_result();
        $prod = $result->fetch_assoc();

        if (!$prod || $prod['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para el producto ID $id_producto.");
        }

        $subtotal = $prod['precio'] * $cantidad;
        $total += $subtotal;

        // Insertar en detalle_ventas
        $stmt = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $prod['precio'], $subtotal);
        $stmt->execute();

        // Actualizar stock
        $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
        $stmt->bind_param("ii", $cantidad, $id_producto);
        $stmt->execute();
    }

    // Actualizar total en ventas y pedidos_online
    $stmt = $conn->prepare("UPDATE ventas SET total = ? WHERE id_venta = ?");
    $stmt->bind_param("di", $total, $id_venta);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE pedidos_online SET total = ? WHERE id_pedido_online = ?");
    $stmt->bind_param("di", $total, $id_pedido);
    $stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Pedido creado exitosamente', 'id_pedido' => $id_pedido]);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    $stmt->close();
    $conn->close();
}