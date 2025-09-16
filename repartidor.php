<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'repartidor') {
    header("Location: iniciar_sesion.php");
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar conexión a la base de datos
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener pedidos asignados al repartidor
$sql = "SELECT p.id_pedido, u.nombre AS cliente, p.total, p.fecha_pedido, p.metodo_envio, p.direccion_envio 
        FROM pedidos p 
        JOIN usuarios u ON p.id_usuario = u.id_usuario 
        WHERE p.metodo_envio = 'domicilio'";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error en la preparación de la consulta: " . $conn->error);
}
$stmt->execute();
$pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel de repartidor de Ferretería BENCO: gestiona pedidos y rutas de entrega.">
    <title>Panel de Repartidor - Ferretería BENCO</title>
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE&libraries=places"></script>
    <script>
        window.csrfToken = '<?php echo $_SESSION['csrf_token']; ?>';
    </script>
</head>
<body class="index">
    <?php include 'header.php'; ?>
    <main class="container my-4">
        <section class="dashboard-hero text-center mb-4 animate__animated animate__fadeIn">
            <h1 class="display-4 text-primary fw-bold">Panel de Repartidor</h1>
            <p class="lead text-secondary">Gestiona tus pedidos asignados y rutas de entrega.</p>
        </section>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fas fa-truck"></i> Pedidos Asignados</h2>
            </div>
            <div class="card-body">
                <?php if (empty($pedidos)): ?>
                    <p class="text-center">No hay pedidos asignados.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Pedido</th>
                                    <th>Cliente</th>
                                    <th>Total (XAF)</th>
                                    <th>Fecha</th>
                                    <th>Envío</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos as $pedido): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pedido['id_pedido']); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['cliente']); ?></td>
                                        <td><?php echo number_format($pedido['total'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['fecha_pedido']); ?></td>
                                        <td><?php echo htmlspecialchars($pedido['metodo_envio'] === 'domicilio' ? $pedido['direccion_envio'] : 'Recogida en tienda'); ?></td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" onclick="verDetalles(<?php echo $pedido['id_pedido']; ?>)">
                                                <i class="fas fa-eye"></i> Detalles
                                            </button>
                                            <?php if ($pedido['metodo_envio'] === 'domicilio'): ?>
                                                <button class="btn btn-info btn-sm" onclick="mostrarRuta('<?php echo htmlspecialchars($pedido['direccion_envio']); ?>')">
                                                    <i class="fas fa-map"></i> Ver Ruta
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-success btn-sm" onclick="actualizarEstado(<?php echo $pedido['id_pedido']; ?>, 'entregado')">
                                                <i class="fas fa-check"></i> Marcar Entregado
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fas fa-map-marked-alt"></i> Mapa de Rutas</h2>
            </div>
            <div class="card-body">
                <div id="map" style="height: 400px;"></div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/repartidor.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>