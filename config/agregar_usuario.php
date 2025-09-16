<?php
require 'db_config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $email = $_POST['email'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $rol = 'vendedor'; // Rol por defecto

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, contrasena, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre_completo, $email, $contrasena, $rol);
    $nombre_completo = $nombre . ' ' . $apellidos;

    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Usuario registrado con éxito.</div>';
    } else {
        echo '<div class="alert alert-danger">Error al registrar usuario.</div>';
    }
}
?>

<h1>Registrar Nuevo Usuario</h1>
<form method="POST">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" name="apellidos" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Correo Electrónico</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
        <label for="contrasena" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
    </div>
    <button type="submit" class="btn btn-primary">Registrar</button>
</form>

<?php include 'footer.php'; ?>