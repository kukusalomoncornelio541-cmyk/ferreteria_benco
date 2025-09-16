<?php
require 'db_config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    $stmt = $conn->prepare("SELECT id_usuario, contrasena FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($contrasena, $user['contrasena'])) {
        $_SESSION['user_id'] = $user['id_usuario'];
        header("Location: index.php");
        exit;
    } else {
        echo '<div class="alert alert-danger">Credenciales incorrectas.</div>';
    }
}
?>

<h1>Iniciar Sesión en BENCO</h1>
<form method="POST">
    <div class="mb-3">
        <label for="email" class="form-label">Correo Electrónico</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
        <label for="contrasena" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
    </div>
    <button type="submit" class="btn btn-primary">Ingresar</button>
</form>
<p class="mt-3">¿Aún no tienes una cuenta? <a href="agregar_usuario.php">Regístrate aquí</a></p>

<?php include 'footer.php'; ?>