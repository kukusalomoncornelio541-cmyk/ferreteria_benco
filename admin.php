<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: iniciar_sesion.php");
    exit;
}
$nombre_usuario = isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : 'Administrador';
$rol = isset($_SESSION['rol']) ? htmlspecialchars($_SESSION['rol']) : 'admin';
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Consultar alertas de stock
try {
    $sql_stock = "SELECT id_producto, nombre, stock FROM productos WHERE stock <= 10 AND activo = 1";
    $stmt_stock = $conn->prepare($sql_stock);
    if ($stmt_stock === false) {
        throw new Exception("Error en la preparación de la consulta de stock: " . $conn->error);
    }
    $stmt_stock->execute();
    $alertas_stock = $stmt_stock->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_stock->close();
} catch (Exception $e) {
    $error_stock = "Error al cargar alertas de stock: " . $e->getMessage();
    $alertas_stock = [];
}

// Consultar pedidos recientes
try {
    $sql_pedidos = "SELECT p.id_pedido_online AS id_pedido, c.nombre AS cliente, p.total, p.fecha_pedido 
                    FROM pedidos_online p 
                    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente 
                    WHERE p.fecha_pedido IS NOT NULL 
                    ORDER BY p.fecha_pedido DESC LIMIT 5";
    $stmt_pedidos = $conn->prepare($sql_pedidos);
    if ($stmt_pedidos === false) {
        throw new Exception("Error en la preparación de la consulta de pedidos: " . $conn->error);
    }
    $stmt_pedidos->execute();
    $ultimos_pedidos = $stmt_pedidos->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_pedidos->close();
} catch (Exception $e) {
    $error_pedidos = "Error al cargar pedidos recientes: " . $e->getMessage();
    $ultimos_pedidos = [];
}

// Consultar últimas facturas
try {
    $sql_facturas = "SELECT v.id_venta, v.fecha_venta, v.total, c.nombre AS cliente 
                     FROM ventas v 
                     LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                     WHERE v.fecha_venta IS NOT NULL AND v.fecha_venta != '0000-00-00 00:00:00' 
                     ORDER BY v.fecha_venta DESC LIMIT 5";
    $stmt_facturas = $conn->prepare($sql_facturas);
    if ($stmt_facturas === false) {
        throw new Exception("Error en la preparación de la consulta de facturas: " . $conn->error);
    }
    $stmt_facturas->execute();
    $ultimas_facturas = $stmt_facturas->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_facturas->close();
} catch (Exception $e) {
    $error_facturas = "Error al cargar facturas recientes: " . $e->getMessage();
    $ultimas_facturas = [];
}

// Consultar todas las facturas
try {
    $sql_todas_facturas = "SELECT v.id_venta, v.fecha_venta, v.total, c.nombre AS cliente 
                           FROM ventas v 
                           LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                           WHERE v.fecha_venta IS NOT NULL AND v.fecha_venta != '0000-00-00 00:00:00' 
                           ORDER BY v.fecha_venta DESC";
    $stmt_todas_facturas = $conn->prepare($sql_todas_facturas);
    if ($stmt_todas_facturas === false) {
        throw new Exception("Error en la preparación de la consulta de todas las facturas: " . $conn->error);
    }
    $stmt_todas_facturas->execute();
    $todas_facturas = $stmt_todas_facturas->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_todas_facturas->close();
} catch (Exception $e) {
    $error_todas_facturas = "Error al cargar todas las facturas: " . $e->getMessage();
    $todas_facturas = [];
}

// Consultar inventario
try {
    $sql_inventario = "SELECT p.id_producto, p.nombre, p.precio, p.stock, c.nombre AS categoria 
                       FROM productos p 
                       JOIN categorias c ON p.id_categoria = c.id_categoria 
                       WHERE p.activo = 1";
    $stmt_inventario = $conn->prepare($sql_inventario);
    if ($stmt_inventario === false) {
        throw new Exception("Error en la preparación de la consulta de inventario: " . $conn->error);
    }
    $stmt_inventario->execute();
    $inventario = $stmt_inventario->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_inventario->close();
} catch (Exception $e) {
    $error_inventario = "Error al cargar inventario: " . $e->getMessage();
    $inventario = [];
}

// Consultar sucursales
try {
    $sql_sucursales = "SELECT id_sucursal, nombre FROM sucursales WHERE activo = 1";
    $stmt_sucursales = $conn->prepare($sql_sucursales);
    if ($stmt_sucursales === false) {
        throw new Exception("Error en la preparación de la consulta de sucursales: " . $conn->error);
    }
    $stmt_sucursales->execute();
    $sucursales = $stmt_sucursales->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_sucursales->close();
} catch (Exception $e) {
    $error_sucursales = "Error al cargar sucursales: " . $e->getMessage();
    $sucursales = [];
}

// Consultar productos para el formulario de pedidos
try {
    $sql_productos = "SELECT id_producto, nombre, precio FROM productos WHERE activo = 1";
    $stmt_productos = $conn->prepare($sql_productos);
    if ($stmt_productos === false) {
        throw new Exception("Error en la preparación de la consulta de productos: " . $conn->error);
    }
    $stmt_productos->execute();
    $productos = $stmt_productos->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_productos->close();
} catch (Exception $e) {
    $error_productos = "Error al cargar productos: " . $e->getMessage();
    $productos = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Ferretería BENCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container my-5">
        <h1 class="text-primary fw-bold mb-4">Panel de Administración - Bienvenido, <?php echo $nombre_usuario; ?></h1>

        <!-- Alertas de Stock -->
        <div class="card section-card mb-4">
            <div class="card-header">Alertas de Stock Mínimo</div>
            <div class="card-body">
                <?php if (isset($error_stock)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_stock); ?></div>
                <?php elseif (empty($alertas_stock)): ?>
                    <p>No hay productos con stock bajo.</p>
                <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($alertas_stock as $alerta): ?>
                            <li class="list-group-item">
                                <?php echo htmlspecialchars($alerta['nombre']); ?> (Stock: <?php echo $alerta['stock']; ?>)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Crear Pedido -->
        <div class="card section-card mb-4">
            <div class="card-header">Crear Pedido</div>
            <div class="card-body">
                <?php if (isset($error_sucursales) || isset($error_productos)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_sucursales ?? $error_productos); ?></div>
                <?php elseif (empty($sucursales) || empty($productos)): ?>
                    <p>No hay sucursales o productos disponibles para crear pedidos.</p>
                <?php else: ?>
                    <form id="crear-pedido-form" class="mb-4">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <input type="hidden" name="productos_pedido" id="productos_pedido" value="[]">
                        <div class="mb-3">
                            <label for="email-cliente" class="form-label">Email del Cliente</label>
                            <input type="email" class="form-control" id="email-cliente" required>
                        </div>
                        <div class="mb-3">
                            <label for="sucursal" class="form-label">Sucursal</label>
                            <select class="form-control" id="sucursal" name="sucursal" required>
                                <option value="" disabled selected>Selecciona una sucursal</option>
                                <?php foreach ($sucursales as $sucursal): ?>
                                    <option value="<?php echo $sucursal['id_sucursal']; ?>">
                                        <?php echo htmlspecialchars($sucursal['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <h5>Productos</h5>
                            <div id="productos-pedido" class="mb-3"></div>
                            <div class="d-flex align-items-end gap-3">
                                <div class="flex-grow-1">
                                    <label for="producto-pedido" class="form-label">Producto</label>
                                    <select class="form-control" id="producto-pedido">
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
                                    <label for="cantidad-pedido" class="form-label">Cantidad</label>
                                    <input type="number" class="form-control" id="cantidad-pedido" min="1" value="1">
                                </div>
                                <button type="button" class="btn btn-secondary" onclick="agregarProductoPedido()">Añadir Producto</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Crear Pedido</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Registrar Venta Diaria -->
        <div class="card section-card mb-4">
            <div class="card-header">Registrar Venta Diaria</div>
            <div class="card-body">
                <form id="ventas-diarias-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="monto-venta" class="form-label">Monto (CFA)</label>
                        <input type="number" class="form-control" id="monto-venta" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion-venta" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion-venta" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Registrar Venta</button>
                </form>
            </div>
        </div>

        <!-- Últimas Facturas -->
        <div class="card section-card mb-4">
            <div class="card-header">Últimas Facturas</div>
            <div class="card-body">
                <?php if (isset($error_facturas)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_facturas); ?></div>
                <?php elseif (empty($ultimas_facturas)): ?>
                    <p>No hay facturas recientes.</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Total (CFA)</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimas_facturas as $factura): ?>
                                <tr>
                                    <td><?php echo $factura['id_venta']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($factura['fecha_venta'])); ?></td>
                                    <td><?php echo htmlspecialchars($factura['cliente'] ?: 'Anónimo'); ?></td>
                                    <td><?php echo number_format($factura['total'], 2); ?></td>
                                    <td>
                                        <button class="btn btn-info btn-sm" onclick="verFactura(<?php echo $factura['id_venta']; ?>)">Ver</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Todas las Facturas -->
        <div class="card section-card mb-4">
            <div class="card-header">
                <h2 class="text-primary">Todas las Facturas</h2>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-success mb-3" onclick="descargarTodasFacturas()">Descargar Todas en PDF</button>
                <?php if (isset($error_todas_facturas)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_todas_facturas); ?></div>
                <?php elseif (empty($todas_facturas)): ?>
                    <p>No hay facturas registradas.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Total (CFA)</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($todas_facturas as $factura): ?>
                                    <tr>
                                        <td><?php echo $factura['id_venta']; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($factura['fecha_venta'])); ?></td>
                                        <td><?php echo htmlspecialchars($factura['cliente'] ?: 'Anónimo'); ?></td>
                                        <td><?php echo number_format($factura['total'], 2); ?></td>
                                        <td>
                                            <button class="btn btn-info btn-sm" onclick="verFactura(<?php echo $factura['id_venta']; ?>)">Ver</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Gestión de Inventario -->
        <div class="card section-card mb-4">
            <div class="card-header">Gestión de Inventario</div>
            <div class="card-body">
                <button class="btn btn-primary mb-3" onclick="agregarProducto()">Añadir Producto</button>
                <?php if (isset($error_inventario)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_inventario); ?></div>
                <?php elseif (empty($inventario)): ?>
                    <p>No hay productos en el inventario.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Precio (CFA)</th>
                                    <th>Stock</th>
                                    <th>Categoría</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inventario as $producto): ?>
                                    <tr>
                                        <td><?php echo $producto['id_producto']; ?></td>
                                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                        <td><?php echo number_format($producto['precio'], 2); ?></td>
                                        <td><?php echo $producto['stock']; ?></td>
                                        <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" onclick="editarProducto(<?php echo $producto['id_producto']; ?>)">Editar</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reporte de Ventas -->
        <div class="card section-card mb-4">
            <div class="card-header">Reporte de Ventas</div>
            <div class="card-body">
                <form id="ventas-reporte-form" class="mb-3">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="fecha-inicio" class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" id="fecha-inicio" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fecha-fin" class="form-label">Fecha Fin</label>
                            <input type="date" class="form-control" id="fecha-fin" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                            <button type="button" class="btn btn-success" onclick="descargarReporte()">Descargar PDF</button>
                        </div>
                    </div>
                </form>
                <canvas id="ventas-chart" height="100"></canvas>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script>
        window.csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>';
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin.js"></script>
</body>
</html>
<?php
$conn->close();
?>