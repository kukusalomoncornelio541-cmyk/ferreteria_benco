<?php
session_start();
require_once '../config/db_config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id']) || !isset($_GET['pedido_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Solicitud inválida']);
    exit;
}

$pedido_id = filter_var($_GET['pedido_id'], FILTER_VALIDATE_INT);
if (!$pedido_id) {
    echo json_encode(['success' => false, 'error' => 'ID de pedido inválido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $current_cart = $input['carrito'] ?? [];

    $stmt = $pdo->prepare("
        SELECT dp.producto_id, dp.cantidad, p.nombre, p.precio, p.stock_actual, p.imagen
        FROM detalles_pedido dp
        JOIN productos p ON dp.producto_id = p.producto_id
        WHERE dp.pedido_id = ?
    ");
    $stmt->execute([$pedido_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $new_cart = $current_cart;
    foreach ($items as $item) {
        if ($item['stock_actual'] < $item['cantidad']) {
            echo json_encode(['success' => false, 'error' => "Stock insuficiente para {$item['nombre']}"]);
            exit;
        }
        $existing = array_filter($new_cart, fn($cart_item) => $cart_item['producto_id'] === $item['producto_id']);
        if ($existing) {
            $existing = reset($existing);
            $existing['cantidad'] += $item['cantidad'];
            if ($existing['cantidad'] > $item['stock_actual']) {
                echo json_encode(['success' => false, 'error' => "Stock máximo alcanzado para {$item['nombre']}"]);
                exit;
            }
        } else {
            $new_cart[] = [
                'producto_id' => $item['producto_id'],
                'nombre' => $item['nombre'],
                'precio' => $item['precio'],
                'cantidad' => $item['cantidad'],
                'imagen' => $item['imagen']
            ];
        }
    }

    echo json_encode(['success' => true, 'carrito' => $new_cart]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error al reordenar: ' . $e->getMessage()]);
}
?>