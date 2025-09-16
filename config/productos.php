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

$result = $conn->query("SELECT * FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria");
$productos_por_categoria = [];
while ($row = $result->fetch_assoc()) {
    $productos_por_categoria[$row['nombre']][] = $row;
}
?>

<h1>Catálogo de Productos</h1>
<?php foreach ($productos_por_categoria as $categoria => $productos): ?>
    <h2><?php echo htmlspecialchars($categoria); ?></h2>
    <div class="row">
        <?php foreach ($productos as $producto): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <p class="card-text"><strong>Precio:</strong> <?php echo number_format($producto['precio'], 2); ?> FCFA</p>
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $producto['id_producto']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-success">Agregar al Carrito</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<?php include 'footer.php'; ?>