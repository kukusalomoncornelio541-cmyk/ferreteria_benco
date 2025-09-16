<?php
session_start();
// Simulamos un usuario logueado
$user = "Blas Bodjabe Mpolo";

// Determinar qué sección mostrar
$section = isset($_GET['section']) ? $_GET['section'] : 'register_sale';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería Benco - Sistema de Ventas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 1em;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        header h1 {
            margin: 0;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 10px 0;
        }
        nav ul li {
            display: inline;
            margin-right: 1em;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2, h3 {
            color: #2c3e50;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 500px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        .product-entry {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .add-product, .remove-product {
            background-color: #e74c3c;
        }
        .add-product {
            background-color: #2ecc71;
        }
        .welcome {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Ferretería Benco</h1>
        <nav>
            <ul>
                <li><a href="index.php?section=search_inventory">Buscar Productos</a></li>
                <li><a href="index.php?section=manage_order">Crear/Editar Pedido</a></li>
                <li><a href="index.php?section=check_stock">Consultar Stock</a></li>
                <li><a href="index.php?section=sales_history">Historial de Ventas</a></li>
                <li><a href="#">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="welcome">Bienvenido, <?php echo htmlspecialchars($user); ?></h2>

        <?php if ($section == 'register_sale'): ?>
        <section id="register-sale">
            <h3>Registrar Venta Física</h3>
            <form method="post" action="process_sale.php">
                <label for="client_name">Nombre del Cliente:</label>
                <input type="text" id="client_name" name="client_name" required>
                
                <label for="payment_method">Método de Pago:</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">Selecciona un método</option>
                    <option value="Efectivo">Efectivo</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="Transferencia Bancaria">Transferencia Bancaria</option>
                    <option value="Mobile Money">Mobile Money</option>
                </select>

                <h4>Productos</h4>
                <div class="product-entry">
                    <select name="products[]" required>
                        <option value="">Selecciona un producto</option>
                        <!-- Opciones dinámicas desde la base de datos -->
                    </select>
                    <button type="button" class="remove-product">Eliminar</button>
                </div>
                <button type="button" class="add-product">Añadir Producto</button>
                <button type="submit">Registrar Venta</button>
            </form>
        </section>

        <section id="generate-invoice">
            <h3>Generar Factura</h3>
            <p>La factura de la última venta se genera automáticamente al registrar una venta.</p>
        </section>

        <?php elseif ($section == 'search_inventory'): ?>
        <section id="search-inventory">
            <h3>Buscar Productos en Inventario</h3>
            <form method="get" action="search_results.php">
                <label for="product_name">Nombre del Producto:</label>
                <input type="text" id="product_name" name="product_name">
                <button type="submit">Buscar</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio (FCFA)</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Resultados dinámicos -->
                </tbody>
            </table>
        </section>

        <?php elseif ($section == 'manage_order'): ?>
        <section id="manage-order">
            <h3>Crear/Editar Pedido Físico</h3>
            <form method="post" action="process_order.php">
                <label for="order_id">ID del Pedido (dejar vacío para nuevo):</label>
                <input type="text" id="order_id" name="order_id">
                
                <label for="product">Producto:</label>
                <select id="product" name="product" required>
                    <option value="">Selecciona un producto</option>
                    <!-- Opciones dinámicas desde la base de datos -->
                </select>
                
                <label for="quantity">Cantidad:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
                
                <label for="client">Cliente:</label>
                <input type="text" id="client" name="client" required>
                
                <button type="submit">Guardar Pedido</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Cliente</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Resultados dinámicos -->
                </tbody>
            </table>
        </section>

        <?php elseif ($section == 'check_stock'): ?>
        <section id="check-stock">
            <h3>Consultar Disponibilidad de Stock</h3>
            <form method="get" action="stock_results.php">
                <label for="stock_product">Producto:</label>
                <select id="stock_product" name="stock_product" required>
                    <option value="">Selecciona un producto</option>
                    <!-- Opciones dinámicas desde la base de datos -->
                </select>
                <button type="submit">Consultar Stock</button>
            </form>
        </section>

        <?php elseif ($section == 'sales_history'): ?>
        <section id="sales-history">
            <h3>Historial de Ventas Propias</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Productos</th>
                        <th>Total (FCFA)</th>
                        <th>Cliente</th>
                        <th>Método de Pago</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Resultados dinámicos -->
                </tbody>
            </table>
        </section>

        <?php else: ?>
        <section>
            <h3>Sección no encontrada</h3>
            <p>Por favor, selecciona una opción válida desde el menú.</p>
        </section>
        <?php endif; ?>
    </div>
</body>
</html>