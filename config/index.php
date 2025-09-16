<?php
require 'db_config.php';
include 'header.php';
?>

<h1 class="text-center">Ferretería BENCO</h1>
<p class="text-center lead">Calidad y confianza en cada herramienta</p>

<div class="text-center my-4">
    <h2>Bienvenido a Ferretería BENCO</h2>
    <p>Tu mejor opción en herramientas y materiales de calidad.</p>
</div>

<div class="row text-center">
    <div class="col-md-4">
        <a href="iniciar_sesion.php" class="btn btn-primary btn-lg">Iniciar Sesión</a>
    </div>
    <div class="col-md-4">
        <a href="agregar_usuario.php" class="btn btn-success btn-lg">Registrarse</a>
    </div>
    <div class="col-md-4">
        <a href="categorias.php" class="btn btn-info btn-lg">Ver Productos</a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <h3>Contacto</h3>
        <p>Teléfono: 555661306</p>
        <p>Email: benco@malabocity.com</p>
        <p>Dirección: Mercado Semu, Malabo</p>
    </div>
</div>

<?php include 'footer.php'; ?>