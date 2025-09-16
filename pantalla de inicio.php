
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ferretería BENCO</title>
  <style>
    /* Reset y estilos generales */
    * {
      box-sizing: border-box;
      margin: 0; padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
body {
  background: url('Captura de pantalla 2025-06-27 024311.png') no-repeat center center fixed;
  background-size: cover;
  color: #333;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
    header {
      background: #1d3557;
      color: white;
      padding: 20px 10px;
      text-align: center;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    header h1 {
      font-size: 2rem;
      letter-spacing: 2px;
      margin-bottom: 5px;
      animation: fadeInDown 1s ease forwards;
    }
    header p {
      font-style: italic;
      font-weight: 600;
      color: #a8dadc;
      animation: fadeInDown 1s ease forwards;
      animation-delay: 0.3s;
    }
    nav {
      margin-top: 15px;
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      animation: fadeInUp 1s ease forwards;
      animation-delay: 0.6s;
    }
    nav button {
      background: #457b9d;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
    }
    nav button:hover, nav button:focus {
      background: #1d3557;
      outline: none;
    }
    main {
      flex: 1;
      padding: 20px;
      max-width: 1200px;
      margin: auto;
      width: 100%;
    }
    section {
      display: none;
      animation: fadeIn 0.8s ease forwards;
    }
    section.active {
      display: block;
    }
    .form-container {
      max-width: 350px;
      margin: auto;
      background: #e0e7f1;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(29,53,87,0.2);
      animation: fadeInScale 0.8s ease forwards;
    }
    form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #1d3557;
    }
    form input[type="text"],
    form input[type="password"],
    form input[type="email"] {
      width: 100%;
      padding: 8px 12px;
      margin-bottom: 15px;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }
    form input[type="text"]:focus,
    form input[type="password"]:focus,
    form input[type="email"]:focus {
      border-color: #457b9d;
      outline: none;
    }
    form button {
      background: #1d3557;
      color: white;
      border: none;
      padding: 10px;
      width: 100%;
      font-weight: 700;
      cursor: pointer;
      border-radius: 6px;
      font-size: 1rem;
      transition: background 0.3s ease;
    }
    form button:hover, form button:focus {
      background: #457b9d;
      outline: none;
    }
    .btn-volver {
      margin-top: 10px;
      background: #a8dadc;
      color: #1d3557;
      font-weight: 700;
    }
    .btn-volver:hover {
      background: #74c0d9;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #1d3557;
      text-transform: uppercase;
      letter-spacing: 1.5px;
    }
    .productos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
      gap: 20px;
      margin-top: 15px;
    }
    .producto {
      background: white;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 3px 7px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .producto:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(29,53,87,0.2);
    }
    .producto img {
      width: 100%;
      max-height: 130px;
      object-fit: contain;
      margin-bottom: 10px;
      border-radius: 6px;
    }
    .producto h4 {
      color: #1d3557;
      margin-bottom: 6px;
      font-weight: 700;
    }
    .producto p {
      font-weight: 600;
      color: #457b9d;
      margin-bottom: 10px;
    }
    .producto button {
      background: #e63946;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
    }
    .producto button:hover {
      background: #a62832;
    }
    footer {
      background: #1d3557;
      color: white;
      padding: 20px 10px;
      text-align: center;
      font-size: 0.9rem;
      margin-top: 30px;
    }
    footer p {
      margin-bottom: 5px;
    }
    .redes a {
      color: #a8dadc;
      text-decoration: none;
      margin: 0 6px;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .redes a:hover, .redes a:focus {
      color: #f1faee;
      outline: none;
    }

    /* Animaciones */
    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    @keyframes fadeInScale {
      from {opacity: 0; transform: scale(0.8);}
      to {opacity: 1; transform: scale(1);}
    }
        #inicio {
      background-color: white;
      padding: 20px 10px; /* menos espacio arriba y abajo */
      text-align: center;
      max-width: 800px;
      margin: 20px auto; /* centrar sección y separarla de bordes */
      border-radius: 8px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1); /* opcional para destacar */
    }

    #inicio h2 {
      font-size: 2.2rem;
      color: #1d3557;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
      margin-bottom: 15px;
    }

    #inicio p {
      font-size: 1.2rem;
      color: #457b9d;
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.2);
      margin: 0 auto;
      max-width: 600px;
    
  </style>
</head>
<body>
<header>
  <h1>FERRETERÍA BENCO</h1>
  <p>Calidad y confianza en cada herramienta</p>
  <nav>
   <a href="iniciar sesion.php">
<button>iniciar sesion</button></a>

          <a href="categorias.php">
<button>Productos</button></a>

          <a href="acerca.php">
<button>Acerca de nosotros</button></a>
     </nav>
</header>
<main>

  <section id="inicio" class="active">
    <h2>Bienvenido a Ferretería BENCO</h2>
    <p>
      Tu mejor opción en herramientas y materiales de calidad.
    </p>
  </section>

  <section id="login">
    <h2>Iniciar Sesión</h2>
    <div class="form-container">
      <form id="form-login">
        <label for="login-usuario">Usuario</label>
        <input type="text" id="login-usuario" name="login-usuario" required />
        <label for="login-password">Contraseña</label>
        <input type="password" id="login-password" name="login-password" required />
        <button type="submit">Entrar</button>
      </form>
      <button class="btn-volver">Volver</button>
    </div>
  </section>

  <section id="registro">
    <h2>Agregar Usuario</h2>
    <div class="form-container">
      <form id="form-registro">
        <label for="registro-usuario">Nuevo Usuario</label>
        <input type="text" id="registro-usuario" name="registro-usuario" required />
        <label for="registro-password">Contraseña</label>
        <input type="password" id="registro-password" name="registro-password" required />
        <button type="submit">Registrar</button>
      </form>
      <button class="btn-volver">Volver</button>
    </div>
  </section>

  <section id="productos">
    <h2>Productos</h2>
    <nav style="text-align:center; margin-bottom: 20px;">
      <button data-seccion="herramientas" style="background:#457b9d; margin:0 5px;">Herramientas</button>
      <button data-seccion="tornilleria" style="background:#457b9d; margin:0 5px;">Tornillería</button>
      <button data-seccion="electricidad" style="background:#457b9d; margin:0 5px;">Electricidad</button>
      <button data-seccion="pinturas" style="background:#457b9d; margin:0 5px;">Pinturas</button>
      <button class="btn-volver" style="background:#a8dadc; color:#1d3557;">Volver</button>
    </nav>
    <div id="herramientas" class="productos-grid"></div>
    <div id="tornilleria" class="productos-grid" style="display:none;"></div>
    <div id="electricidad" class="productos-grid" style="display:none;"></div>
    <div id="pinturas" class="productos-grid" style="display:none;"></div>
  </section>

  <section id="contacto">
    <h2>Contacto</h2>
    <div style="max-width:400px; margin:auto; background:#e0e7f1; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(29,53,87,0.2);">
      <p><strong>Teléfono:</strong> 555661306</p>
      <p><strong>Email:</strong> benco@malabocity.con</p>
      <p><strong>Dirección:</strong> Semu</p>
      <div class="redes" style="margin-top:15px; text-align:center;">
        <a href="https://facebook.com/benco" target="_blank" aria-label="Facebook">Facebook</a> |
        <a href="https://twitter.com/benco" target="_blank" aria-label="Twitter">Twitter</a> |
        <a href="https://instagram.com/benco" target="_blank" aria-label="Instagram">Instagram</a>
      </div>
      <button class="btn-volver" style="margin-top:20px; background:#a8dadc; color:#1d3557;">Volver</button>
    </div>
  </section>
</main>

<footer>
  <p>Ferretería BENCO © 2025</p>
</footer>

<script>
  // Navegación entre secciones principales
  const buttons = document.querySelectorAll('header nav button');
  const sections = document.querySelectorAll('main > section');
  const btnVolver = document.querySelectorAll('.btn-volver');

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.seccion;
      if (!target) return;
      sections.forEach(sec => {
        sec.classList.toggle('active', sec.id === target);
      });
      // Mostrar/ocultar subsecciones productos
      if(target !== 'productos'){
        document.querySelectorAll('#productos > div').forEach(div => div.style.display = 'none');
      } else {
        // Mostrar categoría por defecto cuando se entra a productos
        mostrarCategoria('herramientas');
      }
      window.scrollTo(0,0);
    });
  });

  // Botones "Volver"
  btnVolver.forEach(btn => {
    btn.addEventListener('click', () => {
      sections.forEach(sec => sec.classList.toggle('active', sec.id === 'inicio'));
      // Ocultar subsecciones productos
      document.querySelectorAll('#productos > div').forEach(div => div.style.display = 'none');
      window.scrollTo(0,0);
    });
  });

  // Manejo de usuarios en localStorage
  const usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];

  // Registro de usuario
  const formRegistro = document.getElementById('form-registro');
  formRegistro.addEventListener('submit', e => {
    e.preventDefault();
    const usuario = formRegistro['registro-usuario'].value.trim();
    const password = formRegistro['registro-password'].value.trim();

    if (!usuario || !password) {
      alert('Por favor, complete todos los campos.');
      return;
    }

    if (usuarios.find(u => u.usuario === usuario)) {
      alert('El usuario ya existe.');
      return;
    }

    usuarios.push({ usuario, password });
    localStorage.setItem('usuarios', JSON.stringify(usuarios));
    alert('Usuario registrado correctamente.');
    formRegistro.reset();
  });

  // Inicio de sesión
  const formLogin = document.getElementById('form-login');
  formLogin.addEventListener('submit', e => {
    e.preventDefault();
    const usuario = formLogin['login-usuario'].value.trim();
    const password = formLogin['login-password'].value.trim();

    const usuarioEncontrado = usuarios.find(u => u.usuario === usuario && u.password === password);
    if (usuarioEncontrado) {
      alert('Inicio de sesión exitoso. Bienvenido ' + usuario);
Claro, aquí continúa y completo el código JavaScript para que todo funcione bien, cerrando correctamente las funciones y el script:

formLogin.reset();
      // Opcional: redirigir o mostrar algo tras login exitoso
    } else {
      alert('Usuario o contraseña incorrectos.');
    }
  });

  // Manejo de categorías de productos
  const categoriasBtns = document.querySelectorAll('#productos nav button[data-seccion]');
  const categoriasDivs = {
    herramientas: document.getElementById('herramientas'),
    tornilleria: document.getElementById('tornilleria'),
    electricidad: document.getElementById('electricidad'),
    pinturas: document.getElementById('pinturas'),
  };

  categoriasBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.seccion;
      for (const key in categoriasDivs) {
        categoriasDivs[key].style.display = key === cat ? 'grid' : 'none';
      }
      window.scrollTo(0,0);
    });
  });

  // Botón volver en productos (segundo nav)
  document.querySelectorAll('#productos nav .btn-volver').forEach(btn => {
    btn.addEventListener('click', () => {
      sections.forEach(sec => sec.classList.toggle('active', sec.id === 'inicio'));
      for (const key in categoriasDivs) {
        categoriasDivs[key].style.display = 'none';
      }
      window.scrollTo(0,0);
    });
  });

  // Datos de productos (mínimo 10 por categoría, con imagen, nombre y precio en francos CFA)
  const productos = {
    herramientas: [
      {nombre: 'Martillo', precio: 1500, img: 'https://i.imgur.com/7l1B2Jh.png'},
      {nombre: 'Sierra manual', precio: 3500, img: 'https://i.imgur.com/RSyQQnW.png'},
      {nombre: 'Destornillador', precio: 800, img: 'https://i.imgur.com/IfRuRdf.png'},
      {nombre: 'Alicate', precio: 1200, img: 'https://i.imgur.com/bK7T0Eg.png'},
      {nombre: 'Cinta métrica', precio: 700, img: 'https://i.imgur.com/Hq8j4DQ.png'},
      {nombre: 'Nivel', precio: 2200, img: 'https://i.imgur.com/J9TgQxL.png'},
      {nombre: 'Llave inglesa', precio: 1800, img: 'https://i.imgur.com/Ij1lRYy.png'},
      {nombre: 'Cepillo de carpintero', precio: 2500, img: 'https://i.imgur.com/EhQX2y9.png'},
      {nombre: 'Caja de herramientas', precio: 5500, img: 'https://i.imgur.com/YvhYz5D.png'},
      {nombre: 'Lijadora eléctrica', precio: 7000, img: 'https://i.imgur.com/suJkk5v.png'}
    ],
    tornilleria: [
      {nombre: 'Tornillo M4', precio: 50, img: 'https://i.imgur.com/ZIDduFJ.png'},
      {nombre: 'Tuerca M6', precio: 40, img: 'https://i.imgur.com/8A4b6Rr.png'},
      {nombre: 'Arandela', precio: 30, img: 'https://i.imgur.com/mXSpKXj.png'},
      {nombre: 'Clavo 3"', precio: 20, img: 'https://i.imgur.com/1nmPDRC.png'},
      {nombre: 'Tornillo madera', precio: 60, img: 'https://i.imgur.com/k5xqNvy.png'},
      {nombre: 'Perno', precio: 150, img: 'https://i.imgur.com/7mns8R1.png'},
      {nombre: 'Grampa', precio: 90, img: 'https://i.imgur.com/ul5cgPz.png'},
      {nombre: 'Taco de expansión', precio: 100, img: 'https://i.imgur.com/zoFxnZk.png'},
      {nombre: 'Tornillo drywall', precio: 70, img: 'https://i.imgur.com/X2Sb7o7.png'},
      {nombre: 'Clavo acabado', precio: 55, img: 'https://i.imgur.com/r6A3xBQ.png'}
    ],
    electricidad: [
      {nombre: 'Bombilla LED', precio: 800, img: 'https://i.imgur.com/PMHcsw6.png'},
      {nombre: 'Cable eléctrico', precio: 600, img: 'https://i.imgur.com/PhQlyLF.png'},
      {nombre: 'Interruptor', precio: 1200, img: 'https://i.imgur.com/fnkQr2x.png'},
      {nombre: 'Enchufe', precio: 1100, img: 'https://i.imgur.com/vKPEEyl.png'},
      {nombre: 'Multímetro', precio: 4500, img: 'https://i.imgur.com/4DwR6MZ.png'},
      {nombre: 'Regleta', precio: 2500, img: 'https://i.imgur.com/eK4DtR3.png'},
      {nombre: 'Fusible', precio: 400, img: 'https://i.imgur.com/B0zVfIq.png'},
      {nombre: 'Transformador', precio: 5500, img: 'https://i.imgur.com/ajy5BBX.png'},
      {nombre: 'Porta fusible', precio: 900, img: 'https://i.imgur.com/65cGLwM.png'},
      {nombre: 'Sensor de movimiento', precio: 3200, img: 'https://i.imgur.com/sDWQzOj.png'}
    ],
    pinturas: [
      {nombre: 'Pintura blanca 1L', precio: 3500, img: 'https://i.imgur.com/pIxWMaZ.png'},
      {nombre: 'Pintura roja 1L', precio: 3700, img: 'https://i.imgur.com/7WxQdJi.png'},
      {nombre: 'Pintura azul 1L', precio: 3700, img: 'https://i.imgur.com/6kNVaJk.png'},
      {nombre: 'Pincel 2"', precio: 600, img: 'https://i.imgur.com/h5ZRODk.png'},
      {nombre: 'Rodillo', precio: 1200, img: 'https://i.imgur.com/NvA7HJR.png'},
      {nombre: 'Lija para madera', precio: 500, img: 'https://i.imgur.com/bR4QtnY.png'},
      {nombre: 'Sellador', precio: 4000, img: 'https://i.imgur.com/XaQIx0T.png'},
      {nombre: 'Removedor de pintura', precio: 3000, img: 'https://i.imgur.com/ifx84Ip.png'},
      {nombre: 'Bandeja para pintura', precio: 800, img: 'https://i.imgur.com/iqVovra.png'},
      {nombre: 'Cinta de pintor', precio: 300, img: 'https://i.imgur.com/Swz8w9P.png'}
    ]
  };

  function mostrarCategoria(cat) {
    for (const key in categoriasDivs) {
      categoriasDivs[key].style.display = key === cat ? 'grid' : 'none';
      if(key === cat){
        categoriasDivs[key].innerHTML = '';
        productos[cat].forEach(prod => {
          const div = document.createElement('div');
          div.className = 'producto';
          div.innerHTML = `
            <img src="${prod.img}" alt="${prod.nombre}" />
            <h4>${prod.nombre}</h4>
            <p>${prod.precio.toLocal)} FCFA</p>
            <button>Comprar</button>
          `;
          categoriasDivs[key].appendChild(div);
        });
      }
    }
  }


  // Mostrar categoría inicial
  mostrarCategoria('herramientas');
</script>
</body>
</html>
