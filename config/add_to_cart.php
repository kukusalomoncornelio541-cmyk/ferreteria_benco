<?php
session_start();
header('Content-Type: application/json');

// Depuración: Verificar estado de la sesión
file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Sesión iniciada: " . (session_status() === PHP_SESSION_ACTIVE ? 'Sí' : 'No') . "\n", FILE_APPEND);
file_put_contents('debug.log', date('Y-m-d H:i:s') . " - POST recibido: " . print_r($_POST, true) . "\n", FILE_APPEND);

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Error: Método no permitido\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Error: Token CSRF inválido\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Token CSRF inválido']);
    exit;
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Carrito inicializado\n", FILE_APPEND);
}

// Manejar acciones
$action = isset($_POST['action']) ? $_POST['action'] : 'agregar';
file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Acción: $action\n", FILE_APPEND);

if ($action === 'agregar') {
    // Verificar datos requeridos
    if (!isset($_POST['id']) || !isset($_POST['nombre']) || !isset($_POST['precio']) || !isset($_POST['imagen'])) {
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Error: Datos incompletos\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
        exit;
    }

    // Sanitizar y obtener datos
    $id = (int)$_POST['id'];
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $precio = (float)$_POST['precio'];
    $imagen = htmlspecialchars(trim($_POST['imagen']));
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Añadiendo producto: ID=$id, Nombre=$nombre, Precio=$precio, Imagen=$imagen\n", FILE_APPEND);

    // Verificar si el producto ya está en el carrito
    $found = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id'] == $id) {
            $item['cantidad']++;
            $found = true;
            file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Producto existente, cantidad incrementada: " . $item['cantidad'] . "\n", FILE_APPEND);
            break;
        }
    }
    if (!$found) {
        $_SESSION['carrito'][] = [
            'id' => $id,
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $imagen,
            'cantidad' => 1
        ];
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Nuevo producto añadido al carrito\n", FILE_APPEND);
    }
} elseif ($action === 'obtener') {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Obteniendo carrito\n", FILE_APPEND);
    echo json_encode([
        'success' => true,
        'carrito' => $_SESSION['carrito'],
        'totalItems' => array_sum(array_column($_SESSION['carrito'], 'cantidad'))
    ]);
    exit;
} elseif ($action === 'vaciar') {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Vaciando carrito\n", FILE_APPEND);
    $_SESSION['carrito'] = [];
    echo json_encode([
        'success' => true,
        'carrito' => $_SESSION['carrito'],
        'totalItems' => 0
    ]);
    exit;
} elseif ($action === 'eliminar') {
    if (!isset($_POST['id'])) {
        file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Error: ID de producto requerido\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => 'ID de producto requerido']);
        exit;
    }
    $id = (int)$_POST['id'];
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Eliminando producto con ID: $id\n", FILE_APPEND);
    $_SESSION['carrito'] = array_filter($_SESSION['carrito'], function($item) use ($id) {
        return $item['id'] != $id;
    });
    $_SESSION['carrito'] = array_values($_SESSION['carrito']); // Reindexar el array
    echo json_encode([
        'success' => true,
        'carrito' => $_SESSION['carrito'],
        'totalItems' => array_sum(array_column($_SESSION['carrito'], 'cantidad'))
    ]);
    exit;
} else {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Error: Acción no válida: $action\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Acción no válida']);
    exit;
}

// Calcular total de ítems en el carrito
$totalItems = array_sum(array_column($_SESSION['carrito'], 'cantidad'));
file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Carrito actual: " . print_r($_SESSION['carrito'], true) . "\n", FILE_APPEND);

echo json_encode([
    'success' => true,
    'carrito' => $_SESSION['carrito'],
    'totalItems' => $totalItems
]);
?>