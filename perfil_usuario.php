<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: iniciar_sesion.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT nombre, email FROM usuarios WHERE id_usuario = $user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contrasena = !empty($_POST['contrasena']) ? password_hash($_POST['contrasena'], PASSWORD_DEFAULT) : $user['contrasena'];
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, contrasena = ? WHERE id_usuario = ?");
    $stmt->bind_param("sssi", $nombre, $email, $contrasena, $user_id);
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Perfil actualizado con éxito.</div>';
        $user = $conn->query("SELECT nombre, email FROM usuarios WHERE id_usuario = $user_id")->fetch_assoc();
    } else {
        echo '<div class="alert alert-danger">Error al actualizar el perfil.</div>';
    }
}

$pedidos = $conn->query("SELECT * FROM pedidos_online WHERE id_cliente = $user_id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario - Ferretería BENCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="profile-container">
        <h1 class="mb-4">Perfil de Usuario</h1>
        <div class="row">
            <div class="col-md-6">
                <h3>Actualizar Información</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena">
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </form>
            </div>
            <div class="col-md-6">
                <h3>Historial de Pedidos</h3>
                <?php if ($pedidos->num_rows > 0): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Número de Pedido</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pedido = $pedidos->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $pedido['id_pedido_online']; ?></td>
                                    <td><?php echo $pedido['fecha_pedido']; ?></td>
                                    <td><?php echo ucfirst($pedido['estado']); ?></td>
                                    <td><?php echo number_format($pedido['total'], 2); ?> FCFA</td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No tienes pedidos registrados.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>