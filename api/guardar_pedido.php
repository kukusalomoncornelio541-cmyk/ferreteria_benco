<?php
session_start();
require '../db_config.php';
header('Content-Type: application/json');

// Desactivar la visualización de errores en producción
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Función para enviar respuesta JSON
function enviarRespuesta($success, $data = [], $error = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'error' => $error]);
    exit;
}

// Validar sesión
if (!isset($_SESSION['user_id'])) {
    enviarRespuesta(false, [], 'Debes iniciar sesión para realizar un pedido.');
}

// Obtener y depurar datos de entrada
$input = json_decode(file_get_contents('php://input'), true);
file_put_contents('debug_payload.txt', print_r($input, true)); // Depuración: guardar payload

if (!$input) {
    enviarRespuesta(false, [], 'No se recibió ningún dato en el payload.');
}
if (!isset($input['carrito']) || !is_array($input['carrito']) || empty($input['carrito'])) {
    enviarRespuesta(false, [], 'Carrito no válido o ausente: ' . json_encode($input));
}
if (!isset($input['metodo_pago']) || !in_array($input['metodo_pago'], ['paypal', 'tarjeta', 'efectivo'])) {
    enviarRespuesta(false, [], 'Método de pago no válido o ausente: ' . json_encode($input));
}
if (!isset($input['datos_envio']) || !isset($input['datos_envio']['tipo']) || !in_array($input['datos_envio']['tipo'], ['domicilio', 'recoger'])) {
    enviarRespuesta(false, [], 'Datos de envío no válidos o ausentes: ' . json_encode($input));
}

$carrito = $input['carrito'];
$metodo_pago = $input['metodo_pago'];
$datos_envio = $input['datos_envio'];
$user_id = $_SESSION['user_id'];
$fecha_pedido = date('Y-m-d H:i:s');
$total = 0;

// Validar y calcular el total
foreach ($carrito as $item) {
    if (!isset($item['producto_id'], $item['cantidad'], $item['precio']) || !is_numeric($item['producto_id']) || !is_numeric($item['cantidad']) || !is_numeric($item['precio'])) {
        enviarRespuesta(false, [], 'Datos de producto incompletos: ' . json_encode($item));
    }
    $total += $item['precio'] * $item['cantidad'];
}
$total += ($datos_envio['tipo'] === 'domicilio') ? 3000 : 0; // 3000 XAF para envío

try {
    $conn->begin_transaction();

    // Preparar detalles de envío (almacenar como JSON en direccion_envio)
    $direccion_envio = json_encode(['tipo' => $datos_envio['tipo'], 'detalles' => $datos_envio['detalles']]);

    // Insertar pedido (id_cliente puede ser NULL)
    $id_cliente = null; // Pedidos online no requieren id_cliente
    $stmt = $conn->prepare("INSERT INTO pedidos_online (id_cliente, fecha_pedido, estado, total, metodo_pago, metodo_envio, direccion_envio) VALUES (?, ?, 'pendiente', ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . $conn->error);
    }
    $stmt->bind_param("isdsss", $id_cliente, $fecha_pedido, $total, $metodo_pago, $metodo_pago, $direccion_envio);
    $stmt->execute();
    $pedido_id = $conn->insert_id;

    // Insertar detalles del pedido
    $stmt = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta de detalles: ' . $conn->error);
    }
    foreach ($carrito as $item) {
        $subtotal_item = $item['precio'] * $item['cantidad'];
        $stmt->bind_param("iiidd", $pedido_id, $item['producto_id'], $item['cantidad'], $item['precio'], $subtotal_item);
        $stmt->execute();
    }

    // Insertar en ventas
    $stmt = $conn->prepare("INSERT INTO ventas (id_cliente, id_usuario, id_pedido_online, fecha_venta, total) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta de ventas: ' . $conn->error);
    }
    $stmt->bind_param("iisds", $id_cliente, $user_id, $pedido_id, $fecha_pedido, $total);
    $stmt->execute();

    $conn->commit();
    enviarRespuesta(true, ['pedido_id' => $pedido_id]);
} catch (Exception $e) {
    $conn->rollback();
    $schema = $conn->query("DESCRIBE pedidos_online")->fetch_all(MYSQLI_ASSOC);
    $schema_info = json_encode($schema);
    enviarRespuesta(false, [], 'Error al guardar el pedido: ' . $e->getMessage() . ' | Esquema de pedidos_online: ' . $schema_info);
}
?>