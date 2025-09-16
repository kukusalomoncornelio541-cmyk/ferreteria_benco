<?php
require 'db_config.php';
include 'header.php';

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1;
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    if (isset($_SESSION['carrito'][$product_id])) {
        $_SESSION['carrito'][$product_id] += $quantity;
    } else {
        $_SESSION['carrito'][$product_id] = $quantity;
    }
}

$stmt = $conn->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria WHERE c.nombre = ?");
$stmt->bind_param("s", $categoria);
$categoria = 'Herramientas Manuales';
$stmt->execute();
$result = $stmt->get_result();
?>

<h1 class="mb-4">Tienda de Herramientas Manuales</h1>
<?php if ($result->num_rows > 0): ?>
    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['nombre']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                        <p class="card-text"><strong>Precio:</strong> <?php echo number_format($row['precio'], 2); ?> FCFA</p>
                        <p class="card-text"><strong>Stock:</strong> <?php echo $row['stock']; ?></p>
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $row['id_producto']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-success" <?php echo $row['stock'] == 0 ? 'disabled' : ''; ?>>Agregar al Carrito</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">No hay productos disponibles en esta categoría.</div>
<?php endif; ?>

<div class="mt-4">
    <h3>Carrito de Compras</h3>
    <p><strong>Total:</strong> <?php echo isset($_SESSION['carrito']) ? number_format(calculateTotal($conn), 2) : '0.00'; ?> FCFA</p>
    <a href="carrito.php" class="btn btn-primary">Ver Carrito y Pagar</a>
</div>

<?php
function calculateTotal($conn) {
    $total = 0;
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $id => $quantity) {
            $stmt = $conn->prepare("SELECT precio FROM productos WHERE id_producto = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $producto = $stmt->get_result()->fetch_assoc();
            $total += $producto['precio'] * $quantity;
        }
    }
    return $total;
}
?>

<?php include 'footer.php'; ?>