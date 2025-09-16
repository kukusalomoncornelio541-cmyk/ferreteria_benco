<?php
$nombre_usuario = isset($_SESSION['user_id']) ? (isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : 'Usuario') : 'Invitado';
$rol = isset($_SESSION['rol']) ? htmlspecialchars(ucfirst($_SESSION['rol'])) : 'Invitado';
$cart_count = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="images/logo.png" alt="Ferretería BENCO" class="me-2" style="max-height: 40px;">
                Ferretería BENCO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="acerca.php"><i class="fas fa-info-circle me-1"></i> Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="productos.php"><i class="fas fa-tools me-1"></i> Productos</a>
                    </li>
                    <?php if ($rol === 'Administrador'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php"><i class="fas fa-user-shield me-1"></i> Panel de Admin</a>
                        </li>
                    <?php elseif ($rol === 'Repartidor'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="repartidor.php"><i class="fas fa-truck me-1"></i> Panel de Repartidor</a>
                        </li>
                    <?php elseif ($rol === 'Vendedor'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="vendedor.php"><i class="fas fa-cash-register me-1"></i> Panel de Vendedor</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="miCuentaDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i> Bienvenido, <?php echo $rol . ' ' . $nombre_usuario; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="miCuentaDropdown">
                                <li><a class="dropdown-item" href="perfil_usuario.php"><i class="fas fa-user-cog me-1"></i> Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="mis-pedidos.php"><i class="fas fa-shopping-basket me-1"></i> Mis Pedidos</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="iniciar_sesion.php"><i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="agregar_usuario.php"><i class="fas fa-user-plus me-1"></i> Registrarse</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link cart-icon" href="carrito.php">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="cart-count" class="badge bg-danger"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</body>
</html>