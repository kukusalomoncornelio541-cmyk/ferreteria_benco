let productosSeleccionados = [];

function agregarProductoPedido() {
    const select = document.getElementById('producto-pedido');
    const id = select.value;
    const nombre = select.options[select.selectedIndex].dataset.nombre;
    const precio = parseFloat(select.options[select.selectedIndex].dataset.precio);
    const cantidad = parseInt(document.getElementById('cantidad-pedido').value);

    if (!id || !cantidad || cantidad < 1) {
        Swal.fire('Error', 'Selecciona un producto y una cantidad válida.', 'error');
        return;
    }

    productosSeleccionados.push({ id, nombre, cantidad, precio });
    actualizarListaProductos();
    document.getElementById('producto-pedido').value = '';
    document.getElementById('cantidad-pedido').value = 1;
}

function eliminarProductoPedido(index) {
    productosSeleccionados.splice(index, 1);
    actualizarListaProductos();
}

function actualizarListaProductos() {
    const lista = document.getElementById('productos-pedido');
    lista.innerHTML = '';
    productosSeleccionados.forEach((producto, index) => {
        const div = document.createElement('div');
        div.className = 'd-flex justify-content-between align-items-center mb-2';
        div.innerHTML = `
            <span>${producto.nombre} (${producto.cantidad} x ${producto.precio.toFixed(2)} CFA)</span>
            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProductoPedido(${index})">Eliminar</button>
        `;
        lista.appendChild(div);
    });
    document.getElementById('productos_pedido').value = JSON.stringify(productosSeleccionados);
}

function agregarProducto() {
    Swal.fire({
        title: 'Añadir Producto',
        html: `
            <input type="text" id="nombre-producto" class="form-control mb-2" placeholder="Nombre" required>
            <input type="number" id="precio-producto" class="form-control mb-2" placeholder="Precio (CFA)" step="0.01" min="0" required>
            <input type="number" id="stock-producto" class="form-control mb-2" placeholder="Stock" min="0" required>
            <select id="categoria-producto" class="form-control mb-2" required>
                <option value="" disabled selected>Selecciona una categoría</option>
                <?php
                $categorias = $conn->query("SELECT id_categoria, nombre FROM categorias WHERE activo = 1")->fetch_all(MYSQLI_ASSOC);
                foreach ($categorias as $categoria) {
                    echo "<option value='{$categoria['id_categoria']}'>" . htmlspecialchars($categoria['nombre']) . "</option>";
                }
                ?>
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        preConfirm: () => {
            const nombre = document.getElementById('nombre-producto').value;
            const precio = parseFloat(document.getElementById('precio-producto').value);
            const stock = parseInt(document.getElementById('stock-producto').value);
            const id_categoria = document.getElementById('categoria-producto').value;
            if (!nombre || isNaN(precio) || isNaN(stock) || !id_categoria) {
                Swal.showValidationMessage('Por favor completa todos los campos correctamente.');
                return false;
            }
            return { nombre, precio, stock, id_categoria };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'api/agregar_producto.php',
                method: 'POST',
                data: {
                    csrf_token: window.csrfToken,
                    nombre: result.value.nombre,
                    precio: result.value.precio,
                    stock: result.value.stock,
                    id_categoria: result.value.id_categoria
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Éxito', 'Producto añadido correctamente.', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.error || 'No se pudo añadir el producto.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Error al conectar con el servidor.', 'error');
                }
            });
        }
    });
}

function editarProducto(id) {
    $.ajax({
        url: 'api/obtener_producto.php',
        method: 'GET',
        data: { id_producto: id },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Editar Producto',
                    html: `
                        <input type="text" id="nombre-producto" class="form-control mb-2" value="${response.producto.nombre}" required>
                        <input type="number" id="precio-producto" class="form-control mb-2" value="${response.producto.precio}" step="0.01" min="0" required>
                        <input type="number" id="stock-producto" class="form-control mb-2" value="${response.producto.stock}" min="0" required>
                        <select id="categoria-producto" class="form-control mb-2" required>
                            <option value="" disabled>Selecciona una categoría</option>
                            <?php
                            foreach ($categorias as $categoria) {
                                echo "<option value='{$categoria['id_categoria']}'" . ($categoria['id_categoria'] == '${response.producto.id_categoria}' ? ' selected' : '') . ">" . htmlspecialchars($categoria['nombre']) . "</option>";
                            }
                            ?>
                        </select>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Guardar',
                    preConfirm: () => {
                        const nombre = document.getElementById('nombre-producto').value;
                        const precio = parseFloat(document.getElementById('precio-producto').value);
                        const stock = parseInt(document.getElementById('stock-producto').value);
                        const id_categoria = document.getElementById('categoria-producto').value;
                        if (!nombre || isNaN(precio) || isNaN(stock) || !id_categoria) {
                            Swal.showValidationMessage('Por favor completa todos los campos correctamente.');
                            return false;
                        }
                        return { nombre, precio, stock, id_categoria };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'api/editar_producto.php',
                            method: 'POST',
                            data: {
                                csrf_token: window.csrfToken,
                                id_producto: id,
                                nombre: result.value.nombre,
                                precio: result.value.precio,
                                stock: result.value.stock,
                                id_categoria: result.value.id_categoria
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Éxito', 'Producto actualizado correctamente.', 'success').then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Error', response.error || 'No se pudo actualizar el producto.', 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error', 'Error al conectar con el servidor.', 'error');
                            }
                        });
                    }
                });
            } else {
                Swal.fire('Error', response.error || 'No se pudo cargar el producto.', 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Error al conectar con el servidor.', 'error');
        }
    });
}

function verFactura(id_venta) {
    Swal.fire({
        title: 'Factura #' + id_venta,
        html: 'Cargando...',
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
            $.ajax({
                url: 'api/generar_factura.php',
                method: 'GET',
                data: { id_venta: id_venta },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Factura #' + id_venta,
                            html: response.html,
                            showConfirmButton: true
                        });
                    } else {
                        Swal.fire('Error', response.error || 'No se pudo cargar la factura.', 'error');
                    }
                },
                error: function(jqXHR, textStatus) {
                    Swal.fire('Error', 'Error al conectar con el servidor: ' + textStatus, 'error');
                }
            });
        }
    });
}

function descargarTodasFacturas() {
    window.open('api/descargar_todas_facturas.php', '_blank');
}

$(document).ready(function() {
    $('#crear-pedido-form').on('submit', function(e) {
        e.preventDefault();
        if (productosSeleccionados.length === 0) {
            Swal.fire('Error', 'Debe seleccionar al menos un producto.', 'error');
            return;
        }
        const formData = {
            csrf_token: window.csrfToken,
            email_cliente: $('#email-cliente').val(),
            sucursal: $('#sucursal').val(),
            productos: productosSeleccionados
        };
        $.ajax({
            url: 'api/crear_pedido.php',
            method: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Éxito', 'Pedido creado correctamente.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.error || 'No se pudo crear el pedido.', 'error');
                }
            },
            error: function(jqXHR, textStatus) {
                Swal.fire('Error', 'Error al conectar con el servidor: ' + textStatus, 'error');
            }
        });
    });

    $('#ventas-diarias-form').on('submit', function(e) {
        e.preventDefault();
        const formData = {
            csrf_token: window.csrfToken,
            monto: parseFloat($('#monto-venta').val()),
            descripcion: $('#descripcion-venta').val()
        };
        $.ajax({
            url: 'api/registrar_venta_diaria.php',
            method: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire('Éxito', 'Venta diaria registrada correctamente.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.error || 'No se pudo registrar la venta.', 'error');
                }
            },
            error: function(jqXHR, textStatus) {
                Swal.fire('Error', 'Error al conectar con el servidor: ' + textStatus, 'error');
            }
        });
    });

    $('#ventas-reporte-form').on('submit', function(e) {
        e.preventDefault();
        const fechaInicio = $('#fecha-inicio').val();
        const fechaFin = $('#fecha-fin').val();
        $.ajax({
            url: 'api/reporte_ventas.php',
            method: 'GET',
            data: { fecha_inicio: fechaInicio, fecha_fin: fechaFin },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const ctx = document.getElementById('ventas-chart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: response.data.map(item => item.fecha),
                            datasets: [{
                                label: 'Ventas (CFA)',
                                data: response.data.map(item => item.total),
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                } else {
                    Swal.fire('Error', response.error || 'No se pudo cargar el reporte.', 'error');
                }
            },
            error: function(jqXHR, textStatus) {
                Swal.fire('Error', 'Error al conectar con el servidor: ' + textStatus, 'error');
            }
        });
    });
});

function descargarReporte() {
    const fechaInicio = $('#fecha-inicio').val();
    const fechaFin = $('#fecha-fin').val();
    if (!fechaInicio || !fechaFin) {
        Swal.fire('Error', 'Por favor selecciona ambas fechas.', 'error');
        return;
    }
    window.open(`api/descargar_reporte.php?fecha_inicio=${fechaInicio}&fecha_fin=${fechaFin}`, '_blank');
}