$(document).ready(function() {
    window.agregarProductoVenta = function() {
        const container = document.getElementById('productos-venta');
        const index = container.childElementCount;
        const html = `
            <div class="producto-venta mb-3" id="producto-venta-${index}">
                <select class="form-control producto-select" name="productos[${index}][producto_id]" required>
                    <option value="">Selecciona un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?php echo $producto['id_producto']; ?>">
                            <?php echo htmlspecialchars($producto['nombre']) . ' (Stock: ' . $producto['stock'] . ')'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" class="form-control mt-2" name="productos[${index}][cantidad]" placeholder="Cantidad" min="1" required>
                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="eliminarProductoVenta(${index})"><i class="fas fa-trash"></i> Eliminar</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    };

    window.eliminarProductoVenta = function(index) {
        const elemento = document.getElementById(`producto-venta-${index}`);
        if (elemento) elemento.remove();
    };

    window.verDetalles = function(pedidoId) {
        $.ajax({
            url: 'api/detalles_pedido.php',
            method: 'GET',
            data: { id_pedido: pedidoId },
            headers: { 'Accept': 'application/json' },
            success: function(response) {
                if (response.success) {
                    const detalles = response.data;
                    let html = `
                        <div class="modal show" id="detalles-modal">
                            <div class="modal-content">
                                <span class="close-modal" onclick="$('#detalles-modal').remove()">×</span>
                                <h2><i class="fas fa-file-invoice"></i> Detalles del Pedido #${pedidoId}</h2>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Precio Unitario (XAF)</th>
                                            <th>Total (XAF)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${detalles.map(item => `
                                            <tr>
                                                <td>${item.nombre}</td>
                                                <td>${item.cantidad}</td>
                                                <td>${parseFloat(item.precio_unitario).toFixed(2)}</td>
                                                <td>${(parseFloat(item.precio_unitario) * item.cantidad).toFixed(2)}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                    $('body').append(html);
                    $('#detalles-modal').css('display', 'flex');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.error || 'No se pudieron cargar los detalles.'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: `Error al cargar detalles: ${xhr.statusText}`
                });
            }
        });
    };

    window.actualizarEstado = function(pedidoId, estado) {
        $.ajax({
            url: 'api/actualizar_estado_pedido.php',
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': window.csrfToken
            },
            data: JSON.stringify({ id_pedido: pedidoId, estado: estado, csrf_token: window.csrfToken }),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: 'Estado del pedido actualizado.'
                    });
                    location.reload();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.error || 'No se pudo actualizar el estado.'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: `Error al actualizar estado: ${xhr.statusText}`
                });
            }
        });
    };

    $('#venta-rapida-form').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serializeArray();
        const data = {
            sucursal_id: 0,
            productos: [],
            csrf_token: window.csrfToken
        };
        formData.forEach(item => {
            if (item.name === 'sucursal_id') data.sucursal_id = parseInt(item.value);
            else if (item.name.includes('productos')) {
                const matches = item.name.match(/productos\[(\d+)\]\[(\w+)\]/);
                if (matches) {
                    const index = matches[1];
                    const field = matches[2];
                    if (!data.productos[index]) data.productos[index] = {};
                    data.productos[index][field] = field === 'producto_id' ? parseInt(item.value) : parseInt(item.value) || item.value;
                }
            }
        });
        $.ajax({
            url: 'api/crear_pedido.php',
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': window.csrfToken
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: `Venta #${response.pedido_id} registrada correctamente.`
                    });
                    location.reload();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.error || 'No se pudo registrar la venta.'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: `Error al registrar venta: ${xhr.statusText}`
                });
            }
        });
    });
});