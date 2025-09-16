<?php
require 'db_config.php';
include 'header.php';

$result = $conn->query("SELECT * FROM categorias");
?>

<h1>Categorías</h1>
<div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nombre']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                    <a href="<?php echo strtolower(str_replace(' ', '', $row['nombre'])) . '.php'; ?>" class="btn btn-primary">Ver Productos</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>