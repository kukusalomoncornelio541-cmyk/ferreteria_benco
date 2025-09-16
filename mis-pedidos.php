<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: iniciar_sesion.php");
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT 
            po.id_pedido_online,
            po.fecha_pedido,
            po.total,
            po.estado,
            po.metodo_pago,
            po.direccion_envio
        FROM pedidos_online po
        LEFT JOIN ventas v ON po.id_pedido_online = v.id_pedido_online
        WHERE v.id_usuario = ?
        ORDER BY po.fecha_pedido DESC
    ");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $pedidos = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    error_log("Error al obtener pedidos: " . $e->getMessage());
    $error = "Error al obtener los pedidos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - Ferretería BENCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="index">
    <?php include 'header.php'; ?>
    <div class="pedidos-container container my-5 animate__animated animate__fadeIn">
        <h1 class="text-primary fw-bold mb-4">Mis Pedidos</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (empty($pedidos)): ?>
            <div class="sin-pedidos">
                <i class="fas fa-shopping-basket fa-3x text-primary mb-3"></i>
                <h2 class="text-primary">No tienes pedidos realizados</h2>
                <p class="text-secondary">¡Empieza a comprar en nuestra tienda!</p>
                <a href="productos.php" class="btn btn-primary">Ver Productos</a>
            </div>
        <?php else: ?>
            <?php foreach ($pedidos as $pedido): ?>
                <div class="pedido-card">
                    <div class="pedido-header">
                        <div>
                            <strong>Pedido #<?php echo htmlspecialchars($pedido['id_pedido_online']); ?></strong>
                            <span class="fecha"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></span>
                        </div>
                        <span class="estado-pedido estado-<?php echo strtolower($pedido['estado']); ?>">
                            <?php echo htmlspecialchars($pedido['estado']); ?>
                        </span>
                    </div>
                    <div class="pedido-detalles">
                        <div class="info-pedido">
                            <p><strong>Total:</strong> <?php echo number_format($pedido['total'], 2); ?> CFA</p>
                            <p><strong>Método de Pago:</strong> <?php echo htmlspecialchars($pedido['metodo_pago']); ?></p>
                            <?php
                            $direccion = json_decode($pedido['direccion_envio'], true);
                            $direccion_texto = isset($direccion['detalles']['calle']) ? 
                                htmlspecialchars($direccion['detalles']['calle'] . ', ' . 
                                ($direccion['detalles']['ciudad'] ?? '') . ', ' . 
                                ($direccion['detalles']['codigo_postal'] ?? '')) : 
                                'Recoger en tienda';
                            ?>
                            <p><strong>Dirección de Envío:</strong> <?php echo $direccion_texto; ?></p>
                        </div>
                        <div class="pedido-productos">
                            <?php
                            $stmt = $conn->prepare("
                                SELECT dv.cantidad, dv.precio_unitario, p.nombre
                                FROM detalle_ventas dv
                                JOIN productos p ON dv.id_producto = p.id_producto
                                WHERE dv.id_venta = (
                                    SELECT id_venta FROM ventas WHERE id_pedido_online = ?
                                )
                            ");
                            $stmt->bind_param("i", $pedido['id_pedido_online']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $productos = $result->fetch_all(MYSQLI_ASSOC);
                            
                            foreach ($productos as $producto): ?>
                                <div class="producto-item">
                                    <span><?php echo htmlspecialchars($producto['nombre']); ?></span>
                                    <span><?php echo $producto['cantidad']; ?> x <?php echo number_format($producto['precio_unitario'], 2); ?> CFA</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.pedido-header').forEach(header => {
            header.addEventListener('click', () => {
                const detalles = header.nextElementSibling;
                detalles.classList.toggle('active');
            });
        });
    </script>
</body>
</html>