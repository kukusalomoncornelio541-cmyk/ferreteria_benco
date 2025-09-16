<?php
session_start();
require_once 'db_config.php';

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Evitar caché
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Obtener categorías
$stmt = $conn->prepare("SELECT nombre FROM categorias");
$stmt->execute();
$result = $stmt->get_result();
$categorias = $result->fetch_all(MYSQLI_ASSOC);
$buscar = isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '';
$categoria = isset($_GET['categoria']) ? htmlspecialchars($_GET['categoria']) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explora el catálogo de productos de Ferretería BENCO: herramientas y materiales para tus proyectos.">
    <title>Ferretería BENCO - Productos</title>
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.csrfToken = '<?php echo $_SESSION['csrf_token']; ?>';
        window.productosManager = window.productosManager || { productos: [] };
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container my-4">
        <section class="productos-hero text-center mb-4">
            <h1 class="display-4">Catálogo de Productos</h1>
            <p class="lead">Encuentra las mejores herramientas y materiales para tus proyectos.</p>
        </section>
        <section class="productos-section">
            <div class="filtros-container mb-4" id="filtros-container">
                <input type="text" id="buscar-producto" class="form-control" placeholder="Buscar producto..." aria-label="Buscar producto" value="<?php echo htmlspecialchars($buscar); ?>">
                <select id="categoria-filter" class="form-control" aria-label="Filtrar por categoría">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['nombre']); ?>" <?php echo $cat['nombre'] === $categoria ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" id="precio-min" class="form-control" placeholder="Precio mín." min="0" aria-label="Precio mínimo">
                <input type="number" id="precio-max" class="form-control" placeholder="Precio máx." min="0" aria-label="Precio máximo">
            </div>
            <div class="catalog-container">
                <h2 class="mb-3">Nuestros Productos</h2>
                <div id="loading-message" class="text-center my-4">
                    <i class="fas fa-spinner fa-spin"></i> Cargando productos...
                </div>
                <div class="productos-grid" id="productos-container"></div>
            </div>
        </section>
    </main>
    <div id="cart-modal" class="modal">
        <div class="modal-content cart-modal-content">
            <span class="close-modal" aria-label="Cerrar carrito">×</span>
            <h2><i class="fas fa-shopping-cart"></i> Tu Carrito</h2>
            <div class="carrito-items-container" id="carrito-items"></div>
            <div class="carrito-footer">
                <div id="carrito-totales"></div>
                <div>
                    <button class="btn btn-checkout" onclick="carritoCompras.procesarCompra()"><i class="fas fa-check"></i> Finalizar Compra</button>
                    <button class="btn btn-cancelar" onclick="carritoCompras.vaciarCarrito()"><i class="fas fa-trash"></i> Vaciar Carrito</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/productos.js" defer></script>
    <script src="js/carrito.js" defer></script>
    <script src="js/navigation.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <div id="scroll-progress"></div>
    <button id="back-to-top" aria-label="Volver arriba"><i class="fas fa-arrow-up"></i></button>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>