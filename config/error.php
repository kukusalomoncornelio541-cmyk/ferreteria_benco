<?php
include 'header.php';
?>

<h1>Error</h1>
<p><?php echo isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'Ha ocurrido un error.'; ?></p>
<a href="index.php" class="btn btn-primary">Volver al Inicio</a>

<?php include 'footer.php'; ?>