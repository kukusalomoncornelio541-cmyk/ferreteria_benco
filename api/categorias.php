<?php
require 'db_config.php';
include 'header.php';

$result = $conn->query("SELECT * FROM categorias");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BENCO Ferretería</title>
  <style>
body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-image: url('articulos indispensables para una ferreteria.jpg'); /* Cambia aquí la ruta */
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
  display: flex;
  min-height: 100vh;
  overflow-x: hidden;
}

    /* Barra lateral - oculta por defecto */
    nav.sidebar {
      background-color: #005a87;
      width: 250px;
      min-height: 100vh;
      color: white;
      display: flex;
      flex-direction: column;
      padding-top: 2rem;
      position: fixed;
      left: 0;
      top: 0;
      transition: transform 0.3s ease;
      z-index: 1000;
      transform: translateX(-260px); /* oculta */
    }

    /* Sidebar visible cuando tiene clase active */
    nav.sidebar.active {
      transform: translateX(0);
    }

    nav.sidebar h2 {
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 700;
      font-size: 1.8rem;
      user-select: none;
    }

    nav.sidebar a {
      color: white;
      text-decoration: none;
      padding: 1rem 2rem;
      font-weight: 700;
      border-left: 4px solid transparent;
      transition: background-color 0.3s ease, border-color 0.3s ease;
      display: flex;
      align-items: center;
      gap: 1rem;
      user-select: none;
    }

    nav.sidebar a img {
      width: 24px;
      height: 24px;
      filter: drop-shadow(0 1px 1px rgba(0,0,0,0.2));
    }

    nav.sidebar a:hover,
    nav.sidebar a:focus {
      background-color: #003f5c;
      border-left-color: #ffcc00;
      outline: none;
    }

    /* Contenido principal */
    main.content {
      margin-left: 0;
      padding: 2rem 1.5rem 2rem 1.5rem;
      flex-grow: 1;
      max-width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 4rem; 
      transition: margin-left 0.3s ease;
    }

    /* Cuando sidebar está visible, desplazar contenido */
    nav.sidebar.active ~ main.content {
      margin-left: 250px;
      max-width: calc(100% - 250px);
      padding-top: 2rem;
    }

    header {
      width: 69%;
      background-color:#ffffff;
      color: #1d3557;
      padding: 1.5rem 0;
      text-align: center;
      font-size: 2.4rem;
      font-weight: 700;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
      user-select: none;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
      width: 90%;
      max-width: 1000px;

    }

    @media (max-width: 800px) {
      .container {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 480px) {
      .container {
        grid-template-columns: 1fr;
      }
    }

.category-link {
  background-color: #1d3557;
  color: white;
  text-decoration: none;
  padding: 1rem 1rem; /* Reduce padding para hacer más pequeños los cuadrados */
  font-size: 1.15rem;
  font-weight: 700;
  border-radius: 0;
  box-shadow: 0 8px 16px rgba(0, 90, 135, 0.15);
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  user-select: none;
  aspect-ratio: 1 / 1;
  max-width: 270px; /* limita el tamaño máximo */
}
    .category-link:hover,
    .category-link:focus {
      background-color: #003f5c;
      box-shadow: 0 12px 24px rgba(0, 90, 135, 0.3);
      transform: translateY(-6px);
      outline: none;
    }

    .category-link img {
      width: 60px;
      height: 70px;
      margin-bottom: 1rem;
      object-fit: contain;
      filter: drop-shadow(0 2px 3px rgba(0,0,0,0.15));
    }

   
    .menu-toggle {
      display: block;
      position: fixed;
      top: 1rem;
      left: 1rem;
      background-color: #1d3557;
      border: none;
      color: white;
      font-size: 1.5rem;
      padding: 0.5rem 0.75rem;
      border-radius: 6px;
      cursor: pointer;
      z-index: 1100;
      user-select: none;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
      transition: background-color 0.3s ease;
    }

    .menu-toggle:hover,
    .menu-toggle:focus {
      background-color:#1d3557;
      outline: none;
    }
.category-link img {
  width: 300px;  /* antes 60px */
  height: 200px; /* antes 70px */
  margin-bottom: 1rem;
  object-fit: contain;
  filter: drop-shadow(0 2px 3px rgba(0,0,0,0.15));
}
  </style>
</head>
<body>

  
  <button
    class="menu-toggle"
    aria-label="Abrir menú de navegación"
    aria-expanded="false"
    aria-controls="sidebar"
  >
    ☰
  </button><br>

  <!-- Sidebar con navegación -->
<nav class="sidebar" id="sidebar" role="navigation" aria-label="Menú de categorías">
  <h2>BENCO</h2>
  <a href="pantalla de inicio.html" target="_blank" tabindex="0">
    <img src="https://cdn-icons-png.flaticon.com/512/25/25694.png" alt="Inicio" />
    INICIO
  </a>
  <a href="agregar usuario.html" target="_blank" tabindex="0">
    <img src="https://cdn-icons-png.flaticon.com/512/1087/1087840.png" alt="Iniciar sesión" />
    INICIAR SESION
  </a>
  <a href="tornilleria.html" target="_blank" tabindex="0">
    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077035.png" alt="Acerca de Nosotros" />
    ACERCA DE NOSOTROS
  </a>
</nav><br/>

  <!-- Contenido principal -->
  <main class="content">
    <header>
      CATEGORIAS
    </header>
   <div class="container">
  <a class="category-link" href="electricidad.html" target="_blank" tabindex="0">
    <img src="imagenes/herramientas-electricas.jpg" alt="Herramientas Eléctricas" />
    Herramientas Eléctricas
  </a>
  <a class="category-link" href="pintura.html" target="_blank" tabindex="0">
    <img src="pintura.png" alt="Pinturas" />
    Pinturas
  </a>
  <a class="category-link" href="tornilleria.html" target="_blank" tabindex="0">
    <img src="imagenes/tornilleria.jpg" alt="Tornillería" />
    Tornillería
  </a>
  <a class="category-link" href="fontaneria.html" target="_blank" tabindex="0">
    <img src="imagenes/fontaneria.jpg" alt="Fontanería" />
    Fontanería
  </a>
  <a class="category-link" href="construccion.html" target="_blank" tabindex="0">
    <img src="imagenes/construccion.jpg" alt="Construcción" />
    Construcción
  </a>
  <a class="category-link" href="jardineria.html" target="_blank" tabindex="0">
    <img src="imagenes/jardineria.jpg" alt="Jardinería" />
    Jardinería
  </a>
</div>
  </main>

  <script>
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('nav.sidebar');

    menuToggle.addEventListener('click', () => {
      const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', !isExpanded);
      sidebar.classList.toggle('active');
    });

    // Cerrar sidebar si se hace click fuera de él
    document.addEventListener('click', (e) => {
      if (
        sidebar.classList.contains('active') &&
        !sidebar.contains(e.target) &&
        !menuToggle.contains(e.target)
      ) {
        sidebar.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  </script>
</body>
</html>



<?php include 'footer.php'; ?>