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

$result = $conn->query("SELECT * FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria WHERE c.nombre = 'Construcción'");
?>

<h1>Tienda de Construcción</h1>
<div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nombre']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                    <p class="card-text"><strong>Precio:</strong> <?php echo number_format($row['precio'], 2); ?> FCFA</p>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $row['id_producto']; ?>">
                        <button type="submit" name="add_to_cart" class="btn btn-success">Agregar al Carrito</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<div class="mt-4">
    <h3>Carrito de Compras</h3>
    <p>Total: <?php echo isset($_SESSION['carrito']) ? number_format(calculateTotal($conn), 2) : '0.00'; ?> FCFA</p>
    <a href="carrito.php" class="btn btn-primary">Pagar</a>
</div>

<?php
function calculateTotal($conn) {
    $total = 0;
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $id => $quantity) {
            $result = $conn->query("SELECT precio FROM productos WHERE id_producto = $id");
            $producto = $result->fetch_assoc();
            $total += $producto['precio'] * $quantity;
        }
    }
    return $total;
}
?>

<?php include 'footer.php'; ?>