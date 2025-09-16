<?php
header('Content-Type: application/json');
require '../db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['productos']) || !isset($data['csrf_token'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit;
}

session_start();
if (!hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token CSRF inválido']);
    exit;
}

try {
    // Calcular total y verificar stock
    $total = 0;
    $productos = json_decode($data['productos'], true);
    if (!is_array($productos) || empty($productos)) {
        throw new Exception("No se seleccionaron productos válidos");
    }

    foreach ($productos as $producto) {
        $sql = "SELECT precio, stock FROM productos WHERE id_producto = ? AND activo = 1";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            throw new Exception("Error en la preparación de la consulta de producto: " . $conn->error);
        }
        $stmt->bind_param("i", $producto['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            throw new Exception("Producto no encontrado: " . $producto['id']);
        }
        $prod = $result->fetch_assoc();
        if ($prod['stock'] < $producto['cantidad']) {
            throw new Exception("Stock insuficiente para el producto ID " . $producto['id']);
        }
        $total += $prod['precio'] * $producto['cantidad'];
        $stmt->close();
    }

    // Iniciar transacción
    $conn->begin_transaction();

    // Insertar venta
    $sql = "INSERT INTO ventas (id_usuario, fecha_venta, total) VALUES (?, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta de venta: " . $conn->error);
    }
    $stmt->bind_param("id", $_SESSION['user_id'], $total);
    $stmt->execute();
    $id_venta = $conn->insert_id;
    $stmt->close();

    // Insertar detalles de venta
    foreach ($productos as $producto) {
        $sql = "SELECT precio FROM productos WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            throw new Exception("Error en la preparación de la consulta de precio: " . $conn->error);
        }
        $stmt->bind_param("i", $producto['id']);
        $stmt->execute();
        $precio = $stmt->get_result()->fetch_assoc()['precio'];
        $stmt->close();

        $subtotal = $precio * $producto['cantidad'];
        $sql = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            throw new Exception("Error en la preparación de la consulta de detalle_ventas: " . $conn->error);
        }
        $stmt->bind_param("iiidd", $id_venta, $producto['id'], $producto['cantidad'], $precio, $subtotal);
        $stmt->execute();
        $stmt->close();

        // Actualizar stock
        $sql = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            throw new Exception("Error en la preparación de la consulta de stock: " . $conn->error);
        }
        $stmt->bind_param("ii", $producto['cantidad'], $producto['id']);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Venta registrada exitosamente']);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>