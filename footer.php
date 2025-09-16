<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <footer class="footer bg-primary text-white py-5 mt-auto">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="fw-bold"><img src="img/logo.png" alt="Ferretería BENCO" class="footer-logo me-2" style="max-height: 30px;"> Ferretería BENCO</h5>
                    <p>Calidad y confianza en cada herramienta. Tu aliado para construcción, reparación y decoración.</p>
                    <div class="social-icons mt-3">
                        <a href="#" class="text-accent me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-accent me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-accent"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold">Contacto</h5>
                    <p><i class="fas fa-phone me-2"></i> Teléfono: 555661306</p>
                    <p><i class="fas fa-envelope me-2"></i> Email: benco@malabocity.com</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Dirección: Mercado Semu, Malabo</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-accent"><i class="fas fa-home me-1"></i> Inicio</a></li>
                        <li><a href="contacto.php" class="text-accent"><i class="fas fa-envelope me-1"></i> Contacto</a></li>
                        <li><a href="acerca.php" class="text-accent"><i class="fas fa-info-circle me-1"></i> Acerca de nosotros</a></li>
                        <li><a href="productos.php" class="text-accent"><i class="fas fa-tools me-1"></i> Productos</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light my-4">
            <p class="text-center mb-0">Ferretería BENCO &copy; 2025. Todos los derechos reservados.</p>
        </div>
    </footer>
    <button id="back-to-top" class="btn btn-primary" title="VLac para arriba"><i class="fas fa-arrow-up"></i></button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('back-to-top');
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });
        document.getElementById('back-to-top').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>