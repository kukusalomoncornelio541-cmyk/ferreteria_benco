<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $conn->prepare("SELECT p.id_producto, p.nombre, p.stock, p.stock_minimo, c.nombre AS categoria 
                       FROM productos p 
                       JOIN categorias c ON p.id_categoria = c.id_categoria 
                       WHERE p.stock <= p.stock_minimo");
$stmt->execute();
$alertas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Alertas de stock bajo de Ferretería BENCO.">
    <title>Alertas de Stock - Ferretería BENCO</title>
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container my-4">
        <section class="dashboard-hero text-center mb-4">
            <h1 class="display-4">Alertas de Stock Bajo</h1>
            <p class="lead">Productos con stock igual o menor al mínimo establecido.</p>
        </section>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Alertas de Stock</h2>
            </div>
            <div class="card-body">
                <?php if (empty($alertas)): ?>
                    <p class="text-center">No hay alertas de stock bajo.</p>
                <?php else: ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alertas as $alerta): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($alerta['id_producto']); ?></td>
                                    <td><?php echo htmlspecialchars($alerta['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($alerta['categoria']); ?></td>
                                    <td><?php echo htmlspecialchars($alerta['stock']); ?></td>
                                    <td><?php echo htmlspecialchars($alerta['stock_minimo']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>