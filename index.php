<?php
session_start();
require 'db_config.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería BENCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.csrfToken = '<?php echo $_SESSION['csrf_token']; ?>';
    </script>
</head>
<body class="index">
    <?php include 'header.php'; ?>
    <main>
        <section class="hero animate__animated animate__fadeIn">
            <div class="container text-center">
                <h1 class="display-4 fw-bold text-primary">Bienvenidos a Ferretería BENCO</h1>
                <p class="lead text-secondary">Encuentra todo lo que necesitas para tus proyectos de construcción, reparación y decoración.</p>
                <p class="text-secondary fs-5">En Ferretería BENCO ofrecemos una amplia gama de herramientas manuales, eléctricas, materiales de construcción, pinturas, y más. Con calidad garantizada y precios competitivos, estamos aquí para ayudarte a construir tus sueños, desde pequeños arreglos hasta grandes proyectos.</p>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>