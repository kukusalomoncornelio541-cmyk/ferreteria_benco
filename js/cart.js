document.addEventListener('DOMContentLoaded', () => {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const precio = parseFloat(button.getAttribute('data-precio'));

            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id, nombre, precio, cantidad: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`${nombre} añadido al carrito!`);
                    // Actualizar el contador del carrito
                    const cartCount = document.querySelector('.nav-link[href="carrito.php"]');
                    cartCount.textContent = `🛒 Carrito (${data.cartCount})`;
                } else {
                    alert('Error al añadir al carrito.');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});