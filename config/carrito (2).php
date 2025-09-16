<?php
require 'db_config.php';
include 'header.php';

if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity <= 0) {
        unset($_SESSION['carrito'][$product_id]);
    } else {
        $_SESSION['carrito'][$product_id] = $quantity;
    }
}

if (isset($_POST['pagar']) && isset($_SESSION['user_id'])) {
    $id_cliente = $_SESSION['user_id'];
    $fecha_pedido = date('Y-m-d H:i:s');
    $estado = 'pendiente';
    $direccion_envio = $_POST['direccion_envio'];
    $metodo_pago = $_POST['metodo_pago'];
    $total = calculateTotal($conn);

    $stmt = $conn->prepare("INSERT INTO pedidos_online (id_cliente, fecha_pedido, estado, direccion_envio, metodo_pago, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssd", $id_cliente, $fecha_pedido, $estado, $direccion_envio, $metodo_pago, $total);
    $stmt->execute();
    $id_pedido = $conn->insert_id;

    $stmt_venta = $conn->prepare("INSERT INTO ventas (id_cliente, id_usuario, id_pedido_online, fecha_venta, total) VALUES (?, ?, ?, ?, ?)");
    $stmt_venta->bind_param("iiisd", $id_cliente, $id_cliente, $id_pedido, $fecha_pedido, $total);
    $stmt_venta->execute();
    $id_venta = $conn->insert_id;

    foreach ($_SESSION['carrito'] as $id_producto => $cantidad) {
        $stmt_precio = $conn->prepare("SELECT precio FROM productos WHERE id_producto = ?");
        $stmt_precio->bind_param("i", $id_producto);
        $stmt_precio->execute();
        $producto = $stmt_precio->get_result()->fetch_assoc();
        $subtotal = $producto['precio'] * $cantidad;
        $stmt_detalle = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt_detalle->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $producto['precio'], $subtotal);
        $stmt_detalle->execute();
    }

    $_SESSION['carrito'] = [];
    header("Location: confirmacion_compra.php");
    exit;
} elseif (isset($_POST['pagar']) && !isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-warning">Por favor, inicia sesión para realizar la compra.</div>';
}
?>

<h1 class="mb-4">Carrito de Compras</h1>
<?php if (empty($_SESSION['carrito'])): ?>
    <div class="alert alert-info">El carrito está vacío.</div>
    <a href="productos.php" class="btn btn-primary">Ver Productos</a>
<?php else: ?>
    <form method="POST">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['carrito'] as $id => $quantity) {
                    $stmt = $conn->prepare("SELECT nombre, precio FROM productos WHERE id_producto = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $producto = $stmt->get_result()->fetch_assoc();
                    $subtotal = $producto['precio'] * $quantity;
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td>
                            <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="0" class="form-control w-50 d-inline">
                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                            <button type="submit" name="update_quantity" class="btn btn-sm btn-secondary">Actualizar</button>
                        </td>
                        <td><?php echo number_format($producto['precio'], 2); ?> FCFA</td>
                        <td><?php echo number_format($subtotal, 2); ?> FCFA</td>
                        <td>
                            <button type="submit" name="update_quantity" value="0" class="btn btn-danger btn-sm">Eliminar</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <h3>Total: <?php echo number_format($total, 2); ?> FCFA</h3>
        <div class="mb-3">
            <label for="direccion_envio" class="form-label">Dirección de Envío</label>
            <input type="text" class="form-control" id="direccion_envio" name="direccion_envio" value="Mercado Semu, Malabo" required>
        </div>
        <div class="mb-3">
            <label for="metodo_pago" class="form-label">Método de Pago</label>
            <select class="form-control" id="metodo_pago" name="metodo_pago" required>
                <option value="tarjeta_credito">Tarjeta de Crédito</option>
                <option value="transferencia_bancaria">Transferencia Bancaria</option>
                <option value="pago_contraentrega">Pago Contraentrega</option>
            </select>
        </div>
        <button type="submit" name="pagar" class="btn btn-primary">Pagar</button>
    </form>
<?php endif; ?>

<?php
function calculateTotal($conn) {
    $total = 0;
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $id => $quantity) {
            $stmt = $conn->prepare("SELECT precio FROM productos WHERE id_producto = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $producto = $stmt->get_result()->fetch_assoc();
            $total += $producto['precio'] * $quantity;
        }
    }
    return $total;
}
?>

<?php include 'footer.php'; ?>