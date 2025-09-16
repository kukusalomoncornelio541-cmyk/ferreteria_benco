<?php
header('Content-Type: application/json');
require '../db_config.php';

// Manejo de errores
ini_set('display_errors', 0);
error_reporting(E_ALL);

try {
    $buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
    $categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
    $precio_min = isset($_GET['precio_min']) && is_numeric($_GET['precio_min']) ? floatval($_GET['precio_min']) : '';
    $precio_max = isset($_GET['precio_max']) && is_numeric($_GET['precio_max']) ? floatval($_GET['precio_max']) : '';

    $query = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.imagen, c.nombre AS categoria 
              FROM productos p 
              LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
              WHERE 1=1";
    $params = [];
    $types = "";

    if ($buscar) {
        $query .= " AND p.nombre LIKE ?";
        $params[] = "%$buscar%";
        $types .= "s";
    }
    if ($categoria) {
        $query .= " AND c.nombre = ?";
        $params[] = $categoria;
        $types .= "s";
    }
    if ($precio_min !== '') {
        $query .= " AND p.precio >= ?";
        $params[] = $precio_min;
        $types .= "d";
    }
    if ($precio_max !== '') {
        $query .= " AND p.precio <= ?";
        $params[] = $precio_max;
        $types .= "d";
    }

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception('Error en la consulta: ' . $conn->error);
    }
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $productos = $result->fetch_all(MYSQLI_ASSOC);

    // Depuración: Registrar resultados
    file_put_contents('debug_productos.txt', 'Productos encontrados: ' . print_r($productos, true) . "\n", FILE_APPEND);

    echo json_encode([
        'success' => true,
        'data' => $productos
    ]);
} catch (Exception $e) {
    http_response_code(500);
    // Depuración: Registrar error
    file_put_contents('debug_productos.txt', 'Error: ' . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
$conn->close();
?>