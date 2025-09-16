class CarritoCompras {
    constructor() {
        this.carrito = [];
        this.productosCargados = false;
        this.init();
    }

    init() {
        const savedCart = localStorage.getItem('carrito');
        if (savedCart) {
            try {
                this.carrito = JSON.parse(savedCart);
                this.actualizarContador();
            } catch (error) {
                console.error('Error al parsear carrito del localStorage:', error);
            }
        }
        this.setupEventListeners();
        this.cargarProductos();
    }

    async cargarProductos() {
        try {
            console.log('Intentando cargar productos desde api/productos.php');
            const response = await fetch('api/productos.php', {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`HTTP ${response.status}: ${errorText}`);
            }
            const productos = await response.json();
            console.log('Respuesta de productos:', productos);
            if (productos.success) {
                window.productosManager = { productos: productos.data || [] };
                this.productosCargados = true;
                window.dispatchEvent(new Event('productosCargados'));
                console.log('Productos cargados:', productos.data);
            } else {
                throw new Error(productos.error || 'Error al cargar productos');
            }
        } catch (error) {
            console.error('Error al cargar productos:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `No se pudieron cargar los productos: ${error.message}`,
            });
        }
    }

    setupEventListeners() {
        const cartIcon = document.querySelector('.cart-icon');
        if (cartIcon) {
            cartIcon.addEventListener('click', (e) => {
                e.preventDefault();
                if (this.carrito.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Carrito Vacío',
                        text: 'No hay productos en el carrito.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    this.mostrar();
                }
            });
        }

        document.querySelectorAll('.close-modal').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                    modal.classList.remove('show');
                });
            });
        });

        window.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
                event.target.classList.remove('show');
            }
        });

        window.addEventListener('productosCargados', () => {
            this.productosCargados = true;
            this.actualizarCarrito();
            console.log('Evento productosCargados disparado');
        });
    }

    async verificarSesion() {
        try {
            const response = await fetch('api/verificar_sesion.php', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'include'
            });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${await response.text()}`);
            }
            const data = await response.json();
            console.log('Respuesta de verificar_sesion:', data);
            return data.ok;
        } catch (error) {
            console.error('Error al verificar sesión:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo verificar la sesión: ' + error.message,
            });
            return false;
        }
    }

    async agregarAlCarrito(productoId) {
        if (!this.productosCargados || !window.productosManager?.productos) {
            console.log('Productos no cargados, intentando cargar...');
            await this.cargarProductos();
            if (!this.productosCargados || !window.productosManager?.productos) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Los productos aún no están disponibles.',
                });
                return;
            }
        }

        const producto = window.productosManager.productos.find(p => p.id_producto === parseInt(productoId));
        if (!producto) {
            console.error('Producto no encontrado para id:', productoId);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Producto no encontrado.',
            });
            return;
        }

        const itemExistente = this.carrito.find(item => item.producto_id === productoId);
        if (itemExistente) {
            itemExistente.cant++;
        } else {
            this.carrito.push({ ...producto, producto_id: producto.id_producto, cant: 1, precio: parseFloat(producto.precio) || 0 });
        }

        this.saveCarrito();
        this.actualizarCarrito();
        Swal.fire({
            icon: 'success',
            title: '¡Añadido!',
            text: `${producto.nombre} añadido al carrito.`,
            timer: 1500,
            showConfirmButton: false
        });
    }

    eliminarProducto(index) {
        const producto = this.carrito[index];
        this.carrito.splice(index, 1);
        this.saveCarrito();
        this.actualizarCarrito();
        Swal.fire({
            icon: 'success',
            title: '¡Eliminado!',
            text: `${producto.nombre} eliminado del carrito.`,
            timer: 1500,
            showConfirmButton: false
        });
    }

    modificarCantidad(index, cambio) {
        const item = this.carrito[index];
        if (!item) return;

        item.cant += cambio;
        if (item.cant <= 0) {
            this.carrito.splice(index, 1);
        }
        this.saveCarrito();
        this.actualizarCarrito();
    }

    vaciarCarrito() {
        Swal.fire({
            title: '¿Vaciar carrito?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (result.isConfirmed) {
                this.carrito = [];
                this.saveCarrito();
                this.actualizarCarrito();
                Swal.fire({
                    icon: 'success',
                    title: '¡Carrito Vaciado!',
                    text: 'El carrito ha sido vaciado.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }

    calcularTotales(tipoEnvio = 'recoger') {
        const subtotal = this.carrito.reduce((sum, item) => sum + ((parseFloat(item.precio) || 0) * item.cant), 0);
        const iva = subtotal * 0.21;
        const envio = tipoEnvio === 'domicilio' ? 3000 : 0;
        const total = subtotal + iva + envio;
        return { subtotal, iva, envio, total };
    }

    actualizarContador() {
        const contador = document.querySelector('#cart-count');
        if (contador) {
            const total = this.carrito.reduce((sum, item) => sum + item.cant, 0);
            contador.textContent = total.toString();
            contador.style.display = total > 0 ? 'inline-block' : 'none';
        }
    }

    actualizarCarrito() {
        const itemsCarrito = document.querySelector('#carrito-items');
        const carritoModal = document.querySelector('#cart-modal');
        if (!itemsCarrito || !carritoModal) return;

        itemsCarrito.innerHTML = this.carrito.length === 0 
            ? '<p style="text-align: center; padding: 1.5rem; font-style: italic;">Carrito vacío</p>' 
            : this.carrito.map((item, index) => {
                const precio = parseFloat(item.precio) || 0;
                return `
                <div class="carrito-item">
                    <img src="${item.imagen || 'images/placeholder.png'}" alt="${item.nombre || 'Producto'}" class="carrito-item-imagen">
                    <div class="carrito-item-detalles">
                        <h4>${item.nombre || 'Sin nombre'}</h4>
                        <p class="carrito-item-precio-unitario">${precio.toFixed(2)} XAF / unidad</p>
                        <div class="carrito-item-controles">
                            <button onclick="carritoCompras.modificarCantidad(${index}, -1)" aria-label="Disminuir cantidad">-</button>
                            <span>${item.cant}</span>
                            <button onclick="carritoCompras.modificarCantidad(${index}, 1)" aria-label="Aumentar cantidad">+</button>
                        </div>
                    </div>
                    <div class="carrito-item-precio-total">${(precio * item.cant).toFixed(2)} XAF</div>
                    <button onclick="carritoCompras.eliminarProducto(${index})" class="remove-item" aria-label="Eliminar producto">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            }).join('');

        const { subtotal, iva, envio, total } = this.calcularTotales();
        const totales = document.querySelector('#carrito-totales');
        if (totales) {
            totales.innerHTML = `
                <p>Subtotal: ${subtotal.toFixed(2)} XAF</p>
                <p>IVA (21%): ${iva.toFixed(2)} XAF</p>
                <p>Envío: ${envio.toFixed(2)} XAF</p>
                <p><strong>Total: ${total.toFixed(2)} XAF</strong></p>
            `;
        }
        this.actualizarContador();
    }

    async procesarCompra() {
        if (!this.validarCompra()) return;

        const isAuthenticated = await this.verificarSesion();
        if (!isAuthenticated) {
            Swal.fire({
                icon: 'warning',
                title: 'Sesión no válida',
                text: 'Por favor, inicia sesión.',
                confirmButtonText: 'Ir a Iniciar Sesión'
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = 'iniciar_sesion.php';
                }
            });
            return;
        }

        try {
            const datosUsuario = await this.obtenerDatosUsuario();
            const { subtotal, iva, envio, total } = this.calcularTotales('domicilio');
            const carritoCopia = JSON.parse(JSON.stringify(this.carrito));
            this.mostrarModalPago(datosUsuario, total, async (metodoPago, datosEnvio) => {
                try {
                    const payload = {
                        carrito: this.carrito.map(item => ({
                            producto_id: parseInt(item.producto_id),
                            nombre: item.nombre,
                            precio: parseFloat(item.precio) || 0,
                            cantidad: parseInt(item.cant)
                        })),
                        metodo_pago: metodoPago,
                        datos_envio: datosEnvio
                    };
                    console.log('Payload enviado:', payload);
                    const pedidoId = await this.guardarPedido(payload);
                    if (pedidoId) {
                        this.mostrarFactura(datosUsuario, subtotal, iva, envio, total, metodoPago, datosEnvio, pedidoId, carritoCopia);
                        this.finalizarCompra();
                    } else {
                        throw new Error('No se recibió ID de pedido');
                    }
                } catch (error) {
                    console.error('Error al guardar pedido:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al Generar Pedido',
                        text: `No se pudo generar el pedido: ${error.message}`,
                    });
                }
            });
        } catch (error) {
            console.error('Error al procesar la compra:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `Error al procesar la compra: ${error.message}`,
            });
        }
    }

    validarCompra() {
        if (this.carrito.length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'El carrito está vacío.',
            });
            return false;
        }
        return true;
    }

    async obtenerDatosUsuario() {
        try {
            const response = await fetch('api/obtener_datos_usuario.php', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'include'
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}: ${await response.text()}`);
            const data = await response.json();
            if (!data.success) throw new Error(data.error || 'Error desconocido');
            return data.datos;
        } catch (error) {
            console.error('Error al obtener datos de usuario:', error);
            throw error;
        }
    }

    async guardarPedido(payload) {
        try {
            const response = await fetch('api/guardar_pedido.php', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': window.csrfToken || ''
                },
                body: JSON.stringify(payload),
                credentials: 'include'
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status}: ${text}`);
            }
            const respuesta = await response.json();
            if (!respuesta.success) throw new Error(respuesta.error || 'Error al guardar el pedido');
            if (!respuesta.data.pedido_id) throw new Error('No se recibió ID de pedido');
            return respuesta.data.pedido_id;
        } catch (error) {
            console.error('Error en guardarPedido:', error);
            throw error;
        }
    }

    mostrarModalPago(datosUsuario, total, callback) {
        const modalHTML = `
            <div id="modal-pago" class="modal show">
                <div class="modal-content">
                    <span class="close-modal">×</span>
                    <h2><img src="images/logo.png" alt="Logo Ferretería BENCO" style="width: 40px; vertical-align: middle;"> Finalizar Compra</h2>
                    <div class="user-data">
                        <p><strong>Usuario:</strong> ${datosUsuario.nombre}</p>
                        <p><strong>Email:</strong> ${datosUsuario.email}</p>
                    </div>
                    <form id="form-pago">
                        <div class="form-section">
                            <h3>Método de Pago</h3>
                            <div class="metodo-pago-options">
                                <label><input type="radio" name="metodo-pago" value="tarjeta" required> <i class="fas fa-credit-card"></i> Tarjeta</label>
                                <label><input type="radio" name="metodo-pago" value="paypal"> <i class="fab fa-paypal"></i> PayPal</label>
                                <label><input type="radio" name="metodo-pago" value="efectivo" checked> <i class="fas fa-money-bill-wave"></i> Efectivo</label>
                            </div>
                        </div>
                        <div class="form-section">
                            <h3>Envío</h3>
                            <div class="shipping-options">
                                <label><input type="radio" name="shipping-method" value="domicilio"> Envío a Domicilio (+3000 XAF)</label>
                                <label><input type="radio" name="shipping-method" value="recoger" checked> Recogida en Tienda</label>
                            </div>
                            <div id="direccion-section" style="display: none;">
                                <input type="text" name="calle" placeholder="Calle" required>
                                <input type="text" name="ciudad" placeholder="Ciudad" required>
                                <input type="text" name="codigo_postal" placeholder="Código Postal" required>
                            </div>
                        </div>
                        <div id="data-section"></div>
                        <div class="total-section">
                            <p>Total: <span id="total-amount">${total.toFixed(2)} XAF</span></p>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn-checkout"><i class="fas fa-check"></i> Confirmar</button>
                            <button type="button" class="btn-cancelar cancel-btn"><i class="fas fa-times"></i> Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        const modal = document.querySelector('#modal-pago');
        const form = modal.querySelector('#form-pago');
        if (modal && form) {
            modal.style.display = 'block';
            modal.classList.add('show');
            this.setupForm(form, total, callback);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo cargar el formulario de pago.',
            });
        }
    }

    setupForm(form, totalBase, callback) {
        const metodoInputs = form.querySelectorAll('input[name="metodo-pago"]');
        const shippingInputs = form.querySelectorAll('input[name="shipping-method"]');
        const dataSection = form.querySelector('#data-section');
        const totalAmount = form.querySelector('#total-amount');
        const cancelBtn = form.querySelector('.cancel-btn');
        const direccionSection = form.querySelector('#direccion-section');

        const updateDireccionSection = () => {
            const shippingMethod = form.querySelector('input[name="shipping-method"]:checked')?.value;
            direccionSection.style.display = shippingMethod === 'domicilio' ? 'block' : 'none';
        };

        shippingInputs.forEach(input => {
            input.addEventListener('change', () => {
                updateDireccionSection();
                const total = this.calcularTotales(input.value).total;
                totalAmount.textContent = `${total.toFixed(2)} XAF`;
                totalAmount.parentElement.classList.add('animate__animated', 'animate__pulse');
            });
        });

        metodoInputs.forEach(input => {
            input.addEventListener('change', () => {
                dataSection.innerHTML = this.getDataSection(input.value);
                dataSection.classList.add('animate__animated', 'animate__fadeIn');
            });
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                const metodoPago = form.querySelector('input[name="metodo-pago"]:checked')?.value;
                const shippingMethod = form.querySelector('input[name="shipping-method"]:checked')?.value;
                if (!metodoPago || !shippingMethod) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Selecciona un método de pago y envío.',
                    });
                    return;
                }
                const datosEnvio = {
                    tipo: shippingMethod,
                    detalles: shippingMethod === 'domicilio' ? {
                        calle: form.querySelector('input[name="calle"]').value || '',
                        ciudad: form.querySelector('input[name="ciudad"]').value || '',
                        codigo_postal: form.querySelector('input[name="codigo_postal"]').value || ''
                    } : {}
                };
                document.querySelector('#modal-pago').remove();
                await callback(metodoPago, datosEnvio);
            } catch (error) {
                console.error('Error al enviar el formulario:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al procesar el pago: ' + error.message,
                });
            }
        });

        cancelBtn.addEventListener('click', () => {
            document.querySelector('#modal-pago').remove();
        });

        updateDireccionSection();
        dataSection.innerHTML = this.getDataSection('efectivo');
    }

    getDataSection(metodo) {
        switch (metodo.toLowerCase()) {
            case 'tarjeta':
                return `
                    <div class="card-section">
                        <input type="text" name="card-number" placeholder="Número de Tarjeta" pattern="[0-9]{16}" required>
                        <input type="text" name="expiry-date" placeholder="MM/AA" pattern="(0[1-9]|1[0-2])/[0-9]{2}" required>
                        <input type="text" name="cvv" placeholder="CVV" pattern="[0-9]{3,4}" required>
                        <input type="text" name="card-holder" placeholder="Nombre del Titular" required>
                    </div>
                `;
            case 'paypal':
                return `
                    <div class="paypal-section">
                        <input type="email" name="paypal-email" placeholder="Correo de PayPal" required>
                    </div>
                `;
            case 'efectivo':
                return `
                    <div class="cash-section">
                        <p>Por favor, prepara el efectivo exacto para la entrega.</p>
                    </div>
                `;
            default:
                return '';
        }
    }

    getShippingDetails(form, metodo) {
        const datos = {};
        switch (metodo.toLowerCase()) {
            case 'tarjeta':
                datos.cardNumber = form.querySelector('input[name="card-number"]').value || '';
                datos.expiryDate = form.querySelector('input[name="expiry-date"]').value || '';
                datos.cvv = form.querySelector('input[name="cvv"]').value || '';
                datos.cardHolder = form.querySelector('input[name="card-holder"]').value || '';
                break;
            case 'paypal':
                datos.email = form.querySelector('input[name="paypal-email"]').value || '';
                break;
            case 'efectivo':
                datos.message = 'Pago en efectivo';
                break;
        }
        return datos;
    }

    mostrarFactura(datosUsuario, subtotal, iva, envio, total, metodoPago, datosEnvio, pedidoId, carrito) {
        const factura = document.createElement('div');
        factura.id = 'factura-modal';
        factura.className = 'modal show';
        factura.style.display = 'block';
        const fechaCompra = new Date().toLocaleString('es-ES');
        const direccionEnvio = datosEnvio.tipo === 'domicilio' 
            ? `${datosEnvio.detalles.calle}, ${datosEnvio.detalles.ciudad}, ${datosEnvio.detalles.codigo_postal}`
            : 'Recogida en tienda';
        factura.innerHTML = `
            <div class="modal-content">
                <span class="close-modal" onclick="carritoCompras.cerrarFactura()">×</span>
                <div class="invoice-header">
                    <img src="images/logo.png" alt="Logo Ferretería BENCO" style="width: 40px;">
                    <h1>Factura #${pedidoId}</h1>
                    <p>Ferretería BENCO - ${fechaCompra}</p>
                </div>
                <div class="client-info">
                    <p><strong>Usuario:</strong> ${datosUsuario.nombre}</p>
                    <p><strong>Email:</strong> ${datosUsuario.email}</p>
                    <p><strong>Método de Pago:</strong> ${metodoPago.charAt(0).toUpperCase() + metodoPago.slice(1)}</p>
                    <p><strong>Envío:</strong> ${direccionEnvio}</p>
                </div>
                <table class="invoice-table">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                    ${carrito.map(item => `
                        <tr>
                            <td>${item.nombre || 'Producto'}</td>
                            <td>${item.cant}</td>
                            <td>${(parseFloat(item.precio) || 0).toFixed(2)} XAF</td>
                            <td>${((parseFloat(item.precio) || 0) * item.cant).toFixed(2)} XAF</td>
                        </tr>
                    `).join('')}
                </table>
                <div class="invoice-totals">
                    <p>Subtotal: ${subtotal.toFixed(2)} XAF</p>
                    <p>IVA (21%): ${iva.toFixed(2)} XAF</p>
                    <p>Envío: ${envio.toFixed(2)} XAF</p>
                    <p class="total"><strong>Total: ${total.toFixed(2)} XAF</strong></p>
                </div>
                <div class="invoice-buttons">
                    <button class="btn btn-checkout" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
                    <button class="btn btn-cancelar" onclick="carritoCompras.cerrarFactura()"><i class="fas fa-times"></i> Cerrar</button>
                </div>
            </div>
        `;
        document.body.appendChild(factura);
        Swal.fire({
            icon: 'success',
            title: '¡Compra Exitosa!',
            text: `Pedido #${pedidoId} generado correctamente.`,
            timer: 1500,
            showConfirmButton: false
        });
    }

    cerrarFactura() {
        const facturaModal = document.querySelector('#factura-modal');
        if (facturaModal) {
            facturaModal.classList.remove('show');
            facturaModal.classList.add('animate__animated', 'animate__fadeOut');
            setTimeout(() => {
                facturaModal.remove();
                Swal.fire({
                    icon: 'success',
                    title: '¡Gracias por tu compra!',
                    timer: 1500,
                    showConfirmButton: false
                });
                window.location.href = 'index.php';
            }, 500);
        }
    }

    mostrar() {
        const modal = document.querySelector('#cart-modal');
        if (modal) {
            modal.style.display = 'block';
            modal.classList.add('show', 'animate__animated', 'animate__fadeIn');
            this.actualizarCarrito();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo cargar el carrito.',
            });
        }
    }

    finalizarCompra() {
        this.carrito = [];
        this.saveCarrito();
        this.actualizarCarrito();
    }

    saveCarrito() {
        try {
            localStorage.setItem('carrito', JSON.stringify(this.carrito));
        } catch (error) {
            console.error('Error al guardar el carrito:', error);
        }
    }
}

const carritoCompras = new CarritoCompras();