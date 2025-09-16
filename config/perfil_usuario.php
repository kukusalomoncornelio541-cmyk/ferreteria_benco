<?php
require 'db_config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: iniciar_sesion.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT nombre, email FROM usuarios WHERE id_usuario = $user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ? WHERE id_usuario = ?");
    $stmt->bind_param("ssi", $nombre, $email, $user_id);
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Perfil actualizado con éxito.</div>';
        $user = $conn->query("SELECT nombre, email FROM usuarios WHERE id_usuario = $user_id")->fetch_assoc();
    } else {
        echo '<div class="alert alert-danger">Error al actualizar el perfil.</div>';
    }
}

$pedidos = $conn->query("SELECT * FROM pedidos_online WHERE id_cliente = $user_id");
?>

<h1>Perfil de Usuario</h1>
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
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>

<h3 class="mt-4">Historial de Pedidos</h3>
<?php if ($pedidos->num_rows > 0): ?>
    <table class="table">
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

<?php include 'footer.php'; ?>