<?php
require 'db_config.php';
include 'header.php';

if (isset($_POST['pagar']) && isset($_SESSION['user_id'])) {
    $id_cliente = $_SESSION['user_id'];
    $fecha_pedido = date('Y-m-d H:i:s');
    $estado = 'pendiente';
    $direccion_envio = 'Mercado Semu, Malabo'; // Esto debería ser dinámico
    $metodo_pago = 'tarjeta_credito';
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
        $result = $conn->query("SELECT precio FROM productos WHERE id_producto = $id_producto");
        $producto = $result->fetch_assoc();
        $subtotal = $producto['precio'] * $cantidad;
        $stmt_detalle = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt_detalle->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $producto['precio'], $subtotal);
        $stmt_detalle->execute();
    }

    $_SESSION['carrito'] = [];
    echo '<div class="alert alert-success">Compra realizada con éxito.</div>';
} elseif (isset($_POST['pagar']) && !isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-warning">Por favor, inicia sesión para realizar la compra.</div>';
}
?>

<h1>Carrito de Compras</h1>
<?php if (empty($_SESSION['carrito'])): ?>
    <p>El carrito está vacío.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            foreach ($_SESSION['carrito'] as $id => $quantity) {
                $result = $conn->query("SELECT nombre, precio FROM productos WHERE id_producto = $id");
                $producto = $result->fetch_assoc();
                $subtotal = $producto['precio'] * $quantity;
                $total += $subtotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td><?php echo number_format($producto['precio'], 2); ?> FCFA</td>
                    <td><?php echo number_format($subtotal, 2); ?> FCFA</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <h3>Total: <?php echo number_format($total, 2); ?> FCFA</h3>
    <form method="POST">
        <button type="submit" name="pagar" class="btn btn-primary">Pagar</button>
    </form>
<?php endif; ?>

<?php
function calculateTotal($conn) {
    $total = 0;
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $id => $quantity) {
            $result = $conn->query("SELECT precio FROM productos WHERE id_producto = $id");
            $producto = $result->fetch_assoc();
            $total += $producto['precio'] * $quantity;
        }
    }
    return $total;
}
?>

<?php include 'footer.php'; ?>