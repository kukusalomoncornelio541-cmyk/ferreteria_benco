// repartidor.js
let map, geocoder;

function initMap() {
    map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 3.7556, lng: 8.7817 }, // Coordenadas de Malabo
        zoom: 12
    });
    geocoder = new google.maps.Geocoder();
}

function mostrarRuta(direccion) {
    geocoder.geocode({ address: direccion }, (results, status) => {
        if (status === 'OK') {
            map.setCenter(results[0].geometry.location);
            new google.maps.Marker({
                map: map,
                position: results[0].geometry.location,
                title: direccion
            });
        } else {
            Swal.fire('Error', 'No se pudo encontrar la dirección: ' + status, 'error');
        }
    });
}

function actualizarEstado(id_pedido, estado) {
    fetch('api/actualizar_estado_pedido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            id_pedido,
            estado,
            csrf_token: window.csrfToken
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Éxito', `Pedido #${id_pedido} actualizado a ${estado}.`, 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', data.error, 'error');
        }
    })
    .catch(() => Swal.fire('Error', 'Error al actualizar el estado.', 'error'));
}

function verDetalles(id_pedido) {
    Swal.fire({
        title: 'Detalles del Pedido',
        html: 'Cargando...',
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
            fetch(`api/detalles_pedido.php?id_pedido=${id_pedido}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: `Detalles del Pedido #${id_pedido}`,
                            html: data.html,
                            showConfirmButton: true
                        });
                    } else {
                        Swal.fire('Error', data.error, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'No se pudo cargar los detalles.', 'error'));
        }
    });
}

window.onload = initMap;