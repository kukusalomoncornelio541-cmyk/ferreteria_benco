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
    <title>Acerca de Nosotros - Ferretería BENCO</title>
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
                <h1 class="display-4 fw-bold text-primary">Acerca de Ferretería BENCO</h1>
                <p class="lead text-secondary">Conoce nuestra historia, misión y compromiso con la calidad.</p>
            </div>
        </section>
        <section class="about-section container my-5 animate__animated animate__fadeInUp">
            <div class="row g-4">
                <div class="col-12">
                    <h2 class="text-primary fw-bold mb-4">Nuestra Historia</h2>
                    <p class="text-secondary fs-5">
                        Fundada en el corazón de Malabo, Ferretería BENCO nació con la visión de ser el aliado confiable para todos los proyectos de construcción y decoración. Desde nuestros inicios, hemos trabajado incansablemente para ofrecer herramientas y materiales de la más alta calidad, ayudando a profesionales y aficionados a construir sus sueños.
                    </p>
                </div>
                <div class="col-md-6">
                    <h3 class="text-primary fw-bold mb-3">Misión</h3>
                    <p class="text-secondary">
                        Proveer a nuestros clientes las mejores herramientas y materiales del mercado, con un servicio excepcional y precios competitivos, para que cada proyecto sea un éxito.
                    </p>
                </div>
                <div class="col-md-6">
                    <h3 class="text-primary fw-bold mb-3">Visión</h3>
                    <p class="text-secondary">
                        Ser la ferretería líder en Malabo, reconocida por nuestra calidad, confianza y compromiso con la satisfacción del cliente, impulsando el desarrollo de proyectos innovadores.
                    </p>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="categorias.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i> Explora Nuestros Productos
                    </a>
                </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>