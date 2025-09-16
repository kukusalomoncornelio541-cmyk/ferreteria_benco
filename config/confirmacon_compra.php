<?php
require 'db_config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: iniciar_sesion.php");
    exit;
}

$last_pedido = $conn->query("SELECT * FROM pedidos_online WHERE id_cliente = {$_SESSION['user_id']} ORDER BY id_pedido_online DESC LIMIT 1")->fetch_assoc();
if ($last_pedido) {
    $pedido_id = $last_pedido['id_pedido_online'];
    $detalles = $conn->query("SELECT p.nombre, dv.cantidad, dv.precio_unitario, dv.subtotal FROM detalle_ventas dv JOIN productos p ON dv.id_producto = p.id_producto JOIN ventas v ON dv.id_venta = v.id_venta WHERE v.id_pedido_online = $pedido_id");
}
?>

<h1>Confirmación de Compra</h1>
<?php if ($last_pedido): ?>
    <h3>Gracias por tu compra</h3>
    <p><strong>Número de Pedido:</strong> <?php echo $last_pedido['id_pedido_online']; ?></p>
    <p><strong>Fecha:</strong> <?php echo $last_pedido['fecha_pedido']; ?></p>
    <p><strong>Estado:</strong> <?php echo ucfirst($last_pedido['estado']); ?></p>
    <p><strong>Dirección de Envío:</strong> <?php echo htmlspecialchars($last_pedido['direccion_envio']); ?></p>
    <p><strong>Método de Pago:</strong> <?php echo ucfirst(str_replace('_', ' ', $last_pedido['metodo_pago'])); ?></p>
    <h4>Detalles del Pedido</h4>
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
            <?php while ($detalle = $detalles->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                    <td><?php echo $detalle['cantidad']; ?></td>
                    <td><?php echo number_format($detalle['precio_unitario'], 2); ?> FCFA</td>
                    <td><?php echo number_format($detalle['subtotal'], 2); ?> FCFA</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <p><strong>Total:</strong> <?php echo number_format($last_pedido['total'], 2); ?> FCFA</p>
    <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
<?php else: ?>
    <p>No se encontraron pedidos recientes.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>