<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'vendedor') {
    header("Location: iniciar_sesion.php");
    exit;
}

// Verificar conexión a la base de datos
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener el nombre del vendedor
$sql = "SELECT nombre FROM usuarios WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error en la preparación de la consulta de usuario: " . $conn->error);
}
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$nombre = $result->num_rows > 0 ? htmlspecialchars($result->fetch_assoc()['nombre']) : 'Vendedor';
$stmt->close();

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Obtener lista de clientes y productos
try {
    $clientes = $conn->query("SELECT id_cliente, nombre FROM clientes WHERE activo = 1")->fetch_all(MYSQLI_ASSOC);
    $productos = $conn->query("SELECT id_producto, nombre, precio, stock FROM productos WHERE activo = 1")->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    $error = "Error al obtener datos iniciales: " . $e->getMessage();
    $clientes = [];
    $productos = [];
}

// Procesar registro de venta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'registrar_venta') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Token CSRF inválido.";
    } else {
        $id_cliente = !empty($_POST['id_cliente']) ? intval($_POST['id_cliente']) : null;
        $metodo_pago = $_POST['metodo_pago'] ?? 'efectivo';
        $productos_venta = json_decode($_POST['productos_venta'], true);
        $total = 0;

        if (empty($productos_venta) || !is_array($productos_venta)) {
            $error = "Debe seleccionar al menos un producto.";
        } else {
            $conn->begin_transaction();
            try {
                // Insertar en ventas
                $sql = "INSERT INTO ventas (id_cliente, id_usuario, fecha_venta, total) VALUES (?, ?, NOW(), ?)";
                $stmt = $conn->prepare($sql);
                if ($stmt === false) {
                    throw new Exception("Error en la preparación de la consulta de ventas: " . $conn->error);
                }
                $stmt->bind_param("iid", $id_cliente, $_SESSION['user_id'], $total);
                $stmt->execute();
                $id_venta = $conn->insert_id;
                $stmt->close();

                // Calcular total e insertar detalles
                foreach ($productos_venta as $item) {
                    $id_producto = intval($item['id']);
                    $cantidad = intval($item['cantidad']);
                    $sql = "SELECT precio, stock FROM productos WHERE id_producto = ? AND activo = 1";
                    $stmt = $conn->prepare($sql);
                    if ($stmt === false) {
                        throw new Exception("Error en la preparación de la consulta de producto: " . $conn->error);
                    }
                    $stmt->bind_param("i", $id_producto);
                    $stmt->execute();
                    $producto = $stmt->get_result()->fetch_assoc();
                    $stmt->close();
                    if (!$producto) {
                        throw new Exception("Producto no encontrado: ID " . $id_producto);
                    }
                    if ($producto['stock'] < $cantidad) {
                        throw new Exception("Stock insuficiente para " . $item['nombre']);
                    }
                    $subtotal = $producto['precio'] * $cantidad;
                    $total += $subtotal;

                    $sql = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    if ($stmt === false) {
                        throw new Exception("Error en la preparación de la consulta de detalle_ventas: " . $conn->error);
                    }
                    $stmt->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $producto['precio'], $subtotal);
                    $stmt->execute();
                    $stmt->close();

                    $sql = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
                    $stmt = $conn->prepare($sql);
                    if ($stmt === false) {
                        throw new Exception("Error en la preparación de la consulta de stock: " . $conn->error);
                    }
                    $stmt->bind_param("ii", $cantidad, $id_producto);
                    $stmt->execute();
                    $stmt->close();
                }

                // Actualizar total en ventas
                $sql = "UPDATE ventas SET total = ? WHERE id_venta = ?";
                $stmt = $conn->prepare($sql);
                if ($stmt === false) {
                    throw new Exception("Error en la preparación de la consulta de actualización: " . $conn->error);
                }
                $stmt->bind_param("di", $total, $id_venta);
                $stmt->execute();
                $stmt->close();

                $conn->commit();
                $success = "Venta registrada exitosamente.";
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Error al registrar la venta: " . $e->getMessage();
            }
        }
    }
}

// Procesar búsqueda de productos
$busqueda_productos = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buscar_productos') {
    $nombre_producto = '%' . ($_POST['nombre_producto'] ?? '') . '%';
    $sql = "SELECT p.id_producto, p.nombre, p.precio, p.stock, c.nombre AS categoria 
            FROM productos p 
            JOIN categorias c ON p.id_categoria = c.id_categoria 
            WHERE p.nombre LIKE ? AND p.activo = 1";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        $error = "Error en la preparación de la consulta de búsqueda: " . $conn->error;
    } else {
        $stmt->bind_param("s", $nombre_producto);
        $stmt->execute();
        $busqueda_productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

// Procesar consulta de stock
$stock_producto = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'consultar_stock') {
    $id_producto = intval($_POST['id_producto']);
    $sql = "SELECT nombre, stock FROM productos WHERE id_producto = ? AND activo = 1";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        $error = "Error en la preparación de la consulta de stock: " . $conn->error;
    } else {
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $stock_producto = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Procesar crear/editar pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'guardar_pedido') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Token CSRF inválido.";
    } else {
        $id_pedido = !empty($_POST['id_pedido']) ? intval($_POST['id_pedido']) : null;
        $id_cliente = !empty($_POST['id_cliente']) ? intval($_POST['id_cliente']) : null;
        $id_producto = intval($_POST['id_producto']);
        $cantidad = intval($_POST['cantidad']);
        $metodo_pago = 'efectivo'; // Predeterminado
        $direccion_envio = json_encode(['tipo' => 'recoger', 'detalles' => []]);

        $sql = "SELECT precio, stock FROM productos WHERE id_producto = ? AND activo = 1";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            $error = "Error en la preparación de la consulta de producto: " . $conn->error;
        } else {
            $stmt->bind_param("i", $id_producto);
            $stmt->execute();
            $producto = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$producto) {
                $error = "Producto no encontrado.";
            } elseif ($producto['stock'] < $cantidad) {
                $error = "Stock insuficiente para el producto seleccionado.";
            } else {
                $total = $producto['precio'] * $cantidad;
                $conn->begin_transaction();
                try {
                    if ($id_pedido) {
                        // Actualizar pedido existente
                        $sql = "UPDATE pedidos_online SET id_cliente = ?, total = ?, metodo_pago = ?, direccion_envio = ? WHERE id_pedido_online = ?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de actualización: " . $conn->error);
                        }
                        $stmt->bind_param("idssi", $id_cliente, $total, $metodo_pago, $direccion_envio, $id_pedido);
                        $stmt->execute();
                        $stmt->close();

                        $sql = "SELECT id_venta FROM ventas WHERE id_pedido_online = ?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de venta: " . $conn->error);
                        }
                        $stmt->bind_param("i", $id_pedido);
                        $stmt->execute();
                        $venta = $stmt->get_result()->fetch_assoc();
                        $stmt->close();
                        $id_venta = $venta ? $venta['id_venta'] : null;

                        if ($id_venta) {
                            $sql = "UPDATE detalle_ventas SET id_producto = ?, cantidad = ?, precio_unitario = ?, subtotal = ? WHERE id_venta = ?";
                            $stmt = $conn->prepare($sql);
                            if ($stmt === false) {
                                throw new Exception("Error en la preparación de la consulta de detalle_ventas: " . $conn->error);
                            }
                            $stmt->bind_param("iiddi", $id_producto, $cantidad, $producto['precio'], $total, $id_venta);
                            $stmt->execute();
                            $stmt->close();

                            $sql = "UPDATE ventas SET total = ? WHERE id_venta = ?";
                            $stmt = $conn->prepare($sql);
                            if ($stmt === false) {
                                throw new Exception("Error en la preparación de la consulta de actualización de ventas: " . $conn->error);
                            }
                            $stmt->bind_param("di", $total, $id_venta);
                            $stmt->execute();
                            $stmt->close();
                        } else {
                            throw new Exception("No se encontró la venta asociada al pedido.");
                        }
                    } else {
                        // Crear nuevo pedido
                        $sql = "INSERT INTO pedidos_online (id_cliente, fecha_pedido, estado, direccion_envio, metodo_pago, total) VALUES (?, NOW(), 'pendiente', ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de pedidos_online: " . $conn->error);
                        }
                        $stmt->bind_param("issd", $id_cliente, $direccion_envio, $metodo_pago, $total);
                        $stmt->execute();
                        $id_pedido = $conn->insert_id;
                        $stmt->close();

                        $sql = "INSERT INTO ventas (id_cliente, id_usuario, id_pedido_online, fecha_venta, total) VALUES (?, ?, ?, NOW(), ?)";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de ventas: " . $conn->error);
                        }
                        $stmt->bind_param("iiid", $id_cliente, $_SESSION['user_id'], $id_pedido, $total);
                        $stmt->execute();
                        $id_venta = $conn->insert_id;
                        $stmt->close();

                        $sql = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de detalle_ventas: " . $conn->error);
                        }
                        $stmt->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $producto['precio'], $total);
                        $stmt->execute();
                        $stmt->close();

                        $sql = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de stock: " . $conn->error);
                        }
                        $stmt->bind_param("ii", $cantidad, $id_producto);
                        $stmt->execute();
                        $stmt->close();
                    }
                    $conn->commit();
                    $success = "Pedido guardado exitosamente.";
                } catch (Exception $e) {
                    $conn->rollback();
                    $error = "Error al guardar el pedido: " . $e->getMessage();
                }
            }
        }
    }
}

// Obtener historial de ventas
try {
    $sql = "SELECT v.id_venta, v.id_cliente, v.fecha_venta, v.total, c.nombre AS cliente_nombre, v.id_pedido_online 
            FROM ventas v 
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
            WHERE v.id_usuario = ? AND v.fecha_venta != '0000-00-00 00:00:00' 
            ORDER BY v.fecha_venta DESC";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta de historial: " . $conn->error);
    }
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $ventas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (Exception $e) {
    $error = "Error al obtener el historial de ventas: " . $e->getMessage();
    $ventas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Vendedor - Ferretería BENCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="index">
    <?php include 'header.php'; ?>
    <div class="vendedor-container container my-5 animate__animated animate__fadeIn">
        <h1 class="text-primary fw-bold mb-4">Bienvenido, <?php echo $nombre; ?></h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <!-- Registrar Venta -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-cash-register"></i> Registrar Venta</h2>
            </div>
            <div class="card-body">
                <form id="form-venta" method="POST">
                    <input type="hidden" name="action" value="registrar_venta">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="productos_venta" id="productos_venta" value="[]">
                    <div class="mb-3">
                        <label for="id_cliente" class="form-label">Nombre del Cliente:</label>
                        <select class="form-control" id="id_cliente" name="id_cliente">
                            <option value="">Sin cliente (compra anónima)</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>"><?php echo htmlspecialchars($cliente['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="metodo_pago" class="form-label">Método de Pago:</label>
                        <select class="form-control" id="metodo_pago" name="metodo_pago" required>
                            <option value="" disabled selected>Selecciona un método</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="paypal">PayPal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <h3>Productos</h3>
                        <div id="productos-lista" class="mb-3"></div>
                        <div class="d-flex align-items-end gap-3">
                            <div class="flex-grow-1">
                                <label for="producto_venta" class="form-label">Producto:</label>
                                <select class="form-control" id="producto_venta">
                                    <option value="" disabled selected>Selecciona un producto</option>
                                    <?php foreach ($productos as $producto): ?>
                                        <option value="<?php echo $producto['id_producto']; ?>" 
                                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                                data-precio="<?php echo $producto['precio']; ?>">
                                            <?php echo htmlspecialchars($producto['nombre']); ?> (<?php echo number_format($producto['precio'], 2); ?> CFA)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="cantidad_venta" class="form-label">Cantidad:</label>
                                <input type="number" class="form-control" id="cantidad_venta" min="1" value="1">
                            </div>
                            <button type="button" class="btn btn-primary" onclick="agregarProducto()">Añadir Producto</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Registrar Venta</button>
                </form>
            </div>
        </div>
        <!-- Generar Factura -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-file-invoice"></i> Generar Factura</h2>
            </div>
            <div class="card-body">
                <?php
                try {
                    $sql = "SELECT v.id_venta, v.fecha_venta, v.total, c.nombre AS cliente_nombre 
                            FROM ventas v 
                            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                            WHERE v.id_usuario = ? AND v.fecha_venta != '0000-00-00 00:00:00' 
                            ORDER BY v.fecha_venta DESC LIMIT 1";
                    $stmt = $conn->prepare($sql);
                    if ($stmt === false) {
                        throw new Exception("Error en la preparación de la consulta de factura: " . $conn->error);
                    }
                    $stmt->bind_param("i", $_SESSION['user_id']);
                    $stmt->execute();
                    $ultima_venta = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if ($ultima_venta):
                ?>
                    <p><strong>Factura de la última venta (ID <?php echo $ultima_venta['id_venta']; ?>):</strong></p>
                    <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($ultima_venta['fecha_venta'])); ?></p>
                    <p><strong>Cliente:</strong> <?php echo $ultima_venta['cliente_nombre'] ? htmlspecialchars($ultima_venta['cliente_nombre']) : 'Anónimo'; ?></p>
                    <p><strong>Productos:</strong></p>
                    <ul>
                        <?php
                        $sql = "SELECT dv.cantidad, dv.precio_unitario, p.nombre 
                                FROM detalle_ventas dv 
                                JOIN productos p ON dv.id_producto = p.id_producto 
                                WHERE dv.id_venta = ?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            throw new Exception("Error en la preparación de la consulta de detalles: " . $conn->error);
                        }
                        $stmt->bind_param("i", $ultima_venta['id_venta']);
                        $stmt->execute();
                        $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                        $stmt->close();
                        foreach ($detalles as $detalle): ?>
                            <li><?php echo htmlspecialchars($detalle['nombre']); ?> (<?php echo $detalle['cantidad']; ?> x <?php echo number_format($detalle['precio_unitario'], 2); ?> CFA)</li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Total:</strong> <?php echo number_format($ultima_venta['total'], 2); ?> CFA</p>
                    <button class="btn btn-primary" onclick="verFactura(<?php echo $ultima_venta['id_venta']; ?>)">Ver Factura Completa</button>
                <?php else: ?>
                    <p>No hay ventas registradas para generar factura.</p>
                <?php endif; ?>
                <?php
                } catch (Exception $e) {
                    echo "<div class='alert alert-danger'>Error al cargar la factura: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
                ?>
            </div>
        </div>
        <!-- Buscar Productos -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-search"></i> Buscar Productos en Inventario</h2>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="buscar_productos">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="nombre_producto" class="form-label">Nombre del Producto:</label>
                        <input type="text" class="form-control" id="nombre_producto" name="nombre_producto" placeholder="Ej. Martillo">
                    </div>
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </form>
                <?php if (!empty($busqueda_productos)): ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio (CFA)</th>
                                    <th>Stock</th>
                                    <th>Categoría</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($busqueda_productos as $producto): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                        <td><?php echo number_format($producto['precio'], 2); ?></td>
                                        <td><?php echo $producto['stock']; ?></td>
                                        <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- Crear/Editar Pedido -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-shopping-cart"></i> Crear/Editar Pedido</h2>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="guardar_pedido">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="id_pedido" class="form-label">ID del Pedido (dejar vacío para nuevo):</label>
                        <input type="number" class="form-control" id="id_pedido" name="id_pedido">
                    </div>
                    <div class="mb-3">
                        <label for="id_cliente_pedido" class="form-label">Cliente:</label>
                        <select class="form-control" id="id_cliente_pedido" name="id_cliente">
                            <option value="">Sin cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>"><?php echo htmlspecialchars($cliente['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_producto_pedido" class="form-label">Producto:</label>
                        <select class="form-control" id="id_producto_pedido" name="id_producto" required>
                            <option value="" disabled selected>Selecciona un producto</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo $producto['id_producto']; ?>">
                                    <?php echo htmlspecialchars($producto['nombre']); ?> (<?php echo number_format($producto['precio'], 2); ?> CFA)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad_pedido" class="form-label">Cantidad:</label>
                        <input type="number" class="form-control" id="cantidad_pedido" name="cantidad" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Pedido</button>
                </form>
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID Pedido</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Cliente</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $sql = "SELECT po.id_pedido_online, p.nombre AS producto_nombre, dv.cantidad, c.nombre AS cliente_nombre 
                                        FROM pedidos_online po 
                                        LEFT JOIN ventas v ON po.id_pedido_online = v.id_pedido_online 
                                        LEFT JOIN detalle_ventas dv ON v.id_venta = dv.id_venta 
                                        LEFT JOIN productos p ON dv.id_producto = p.id_producto 
                                        LEFT JOIN clientes c ON po.id_cliente = c.id_cliente 
                                        WHERE v.id_usuario = ? AND v.fecha_venta != '0000-00-00 00:00:00'";
                                $stmt = $conn->prepare($sql);
                                if ($stmt === false) {
                                    throw new Exception("Error en la preparación de la consulta de pedidos: " . $conn->error);
                                }
                                $stmt->bind_param("i", $_SESSION['user_id']);
                                $stmt->execute();
                                $pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                                $stmt->close();
                                foreach ($pedidos as $pedido):
                                    if ($pedido['id_pedido_online']): // Solo mostrar pedidos válidos
                                ?>
                                    <tr>
                                        <td><?php echo $pedido['id_pedido_online']; ?></td>
                                        <td><?php echo htmlspecialchars($pedido['producto_nombre'] ?: 'Desconocido'); ?></td>
                                        <td><?php echo $pedido['cantidad'] ?: '0'; ?></td>
                                        <td><?php echo htmlspecialchars($pedido['cliente_nombre'] ?: 'Anónimo'); ?></td>
                                    </tr>
                                <?php
                                    endif;
                                endforeach;
                            } catch (Exception $e) {
                                echo "<tr><td colspan='4' class='alert alert-danger'>Error al cargar pedidos: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Consultar Stock -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-warehouse"></i> Consultar Disponibilidad de Stock</h2>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="consultar_stock">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="id_producto_stock" class="form-label">Producto:</label>
                        <select class="form-control" id="id_producto_stock" name="id_producto" required>
                            <option value="" disabled selected>Selecciona un producto</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo $producto['id_producto']; ?>">
                                    <?php echo htmlspecialchars($producto['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Consultar Stock</button>
                </form>
                <?php if ($stock_producto): ?>
                    <p class="mt-3"><strong><?php echo htmlspecialchars($stock_producto['nombre']); ?>:</strong> <?php echo $stock_producto['stock']; ?> unidades disponibles</p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Historial de Ventas -->
        <div class="section-card card mb-5">
            <div class="card-header">
                <h2 class="text-primary"><i class="fas fa-history"></i> Historial de Ventas</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Productos</th>
                                <th>Total (CFA)</th>
                                <th>Cliente</th>
                                <th>Método de Pago</th>
                                <th>Fecha</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventas as $venta): ?>
                                <tr>
                                    <td><?php echo $venta['id_venta']; ?></td>
                                    <td>
                                        <?php
                                        try {
                                            $sql = "SELECT dv.cantidad, p.nombre 
                                                    FROM detalle_ventas dv 
                                                    JOIN productos p ON dv.id_producto = p.id_producto 
                                                    WHERE dv.id_venta = ?";
                                            $stmt = $conn->prepare($sql);
                                            if ($stmt === false) {
                                                throw new Exception("Error en la preparación de la consulta de detalles: " . $conn->error);
                                            }
                                            $stmt->bind_param("i", $venta['id_venta']);
                                            $stmt->execute();
                                            $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                                            $stmt->close();
                                            foreach ($detalles as $detalle) {
                                                echo htmlspecialchars($detalle['nombre']) . " (" . $detalle['cantidad'] . ")<br>";
                                            }
                                            if (empty($detalles)) {
                                                echo "Sin productos";
                                            }
                                        } catch (Exception $e) {
                                            echo "<span class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</span>";
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo number_format($venta['total'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($venta['cliente_nombre'] ?: 'Anónimo'); ?></td>
                                    <td>
                                        <?php
                                        if ($venta['id_pedido_online']) {
                                            try {
                                                $sql = "SELECT metodo_pago FROM pedidos_online WHERE id_pedido_online = ?";
                                                $stmt = $conn->prepare($sql);
                                                if ($stmt === false) {
                                                    throw new Exception("Error en la preparación de la consulta de método de pago: " . $conn->error);
                                                }
                                                $stmt->bind_param("i", $venta['id_pedido_online']);
                                                $stmt->execute();
                                                $metodo = $stmt->get_result()->fetch_assoc();
                                                $stmt->close();
                                                echo htmlspecialchars($metodo['metodo_pago'] ?? 'Sin pedido asociado');
                                            } catch (Exception $e) {
                                                echo "<span class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</span>";
                                            }
                                        } else {
                                            echo "Sin pedido asociado";
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?></td>
                                    <td>
                                        <button class="btn btn-primary btn-sm" onclick="verFactura(<?php echo $venta['id_venta']; ?>)">Ver Factura</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($ventas)): ?>
                                <tr>
                                    <td colspan="7">No hay ventas registradas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let productosSeleccionados = [];
        function agregarProducto() {
            const select = document.getElementById('producto_venta');
            const id = select.value;
            const nombre = select.options[select.selectedIndex].dataset.nombre;
            const precio = parseFloat(select.options[select.selectedIndex].dataset.precio);
            const cantidad = parseInt(document.getElementById('cantidad_venta').value);

            if (!id || !cantidad || cantidad < 1) {
                Swal.fire('Error', 'Selecciona un producto y una cantidad válida.', 'error');
                return;
            }

            productosSeleccionados.push({ id, nombre, cantidad, precio });
            actualizarListaProductos();
            document.getElementById('producto_venta').value = '';
            document.getElementById('cantidad_venta').value = 1;
        }

        function eliminarProducto(index) {
            productosSeleccionados.splice(index, 1);
            actualizarListaProductos();
        }

        function actualizarListaProductos() {
            const lista = document.getElementById('productos-lista');
            lista.innerHTML = '';
            productosSeleccionados.forEach((producto, index) => {
                const div = document.createElement('div');
                div.className = 'd-flex justify-content-between align-items-center mb-2';
                div.innerHTML = `
                    <span>${producto.nombre} (${producto.cantidad} x ${producto.precio.toFixed(2)} CFA)</span>
                    <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProducto(${index})">Eliminar</button>
                `;
                lista.appendChild(div);
            });
            document.getElementById('productos_venta').value = JSON.stringify(productosSeleccionados);
        }

        function verFactura(id_venta) {
            Swal.fire({
                title: 'Factura Venta #' + id_venta,
                html: 'Cargando...',
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                    $.get('api/generar_factura.php?id_venta=' + id_venta)
                        .done(function(data) {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Factura Venta #' + id_venta,
                                    html: data.html,
                                    showConfirmButton: true
                                });
                            } else {
                                Swal.fire('Error', data.error || 'No se pudo cargar la factura.', 'error');
                            }
                        })
                        .fail(function(jqXHR, textStatus, errorThrown) {
                            Swal.fire('Error', 'Error al cargar la factura: ' + textStatus, 'error');
                        });
                }
            });
        }

        document.getElementById('form-venta').addEventListener('submit', function(e) {
            if (productosSeleccionados.length === 0) {
                e.preventDefault();
                Swal.fire('Error', 'Debe seleccionar al menos un producto.', 'error');
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>