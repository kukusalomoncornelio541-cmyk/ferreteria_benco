document.addEventListener('DOMContentLoaded', () => {
    const buscarInput = document.getElementById('buscar-producto');
    const categoriaFilter = document.getElementById('categoria-filter');
    const precioMin = document.getElementById('precio-min');
    const precioMax = document.getElementById('precio-max');
    const productosContainer = document.getElementById('productos-container');
    const loadingMessage = document.getElementById('loading-message');

    function cargarProductos() {
        const params = new URLSearchParams({
            buscar: buscarInput.value,
            categoria: categoriaFilter.value,
            precio_min: precioMin.value,
            precio_max: precioMax.value
        });

        loadingMessage.style.display = 'block';
        productosContainer.innerHTML = '';

        fetch(`api/productos.php?${params.toString()}`, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            loadingMessage.style.display = 'none';
            if (data.success && data.data) {
                window.productosManager.productos = data.data;
                renderProductos(data.data);
            } else {
                throw new Error(data.error || 'Error al cargar productos');
            }
        })
        .catch(error => {
            loadingMessage.style.display = 'none';
            console.error('Error al cargar productos:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `No se pudieron cargar los productos: ${error.message}`,
            });
        });
    }

    function renderProductos(productos) {
        productosContainer.innerHTML = productos.length === 0
            ? '<p class="text-center">No se encontraron productos.</p>'
            : productos.map(producto => `
                <div class="producto-card">
                    <img src="${producto.imagen || 'images/placeholder.png'}" alt="${producto.nombre}" class="producto-imagen">
                    <h3>${producto.nombre}</h3>
                    <p>${producto.descripcion}</p>
                    <p class="precio">${parseFloat(producto.precio).toFixed(2)} XAF</p>
                    <button class="btn btn-primary" onclick="carritoCompras.agregarAlCarrito(${producto.id_producto})">
                        <i class="fas fa-cart-plus"></i> Añadir al Carrito
                    </button>
                </div>
            `).join('');
    }

    // Event listeners para filtros
    buscarInput.addEventListener('input', () => cargarProductos());
    categoriaFilter.addEventListener('change', () => cargarProductos());
    precioMin.addEventListener('input', () => cargarProductos());
    precioMax.addEventListener('input', () => cargarProductos());

    // Cargar productos inicialmente
    cargarProductos();
});