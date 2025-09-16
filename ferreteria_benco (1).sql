-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-07-2025 a las 15:03:49
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30
create database ferreteria_benco;
use ferreteria_benco;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ferreteria_benco`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`) VALUES
(1, 'Herramientas Manuales', 'Herramientas manuales como martillos, destornilladores y llaves'),
(2, 'Herramientas Eléctricas', 'Herramientas eléctricas como taladros y sierras'),
(3, 'Pinturas', 'Pinturas y accesorios para pintar'),
(4, 'Plomería', 'Materiales para instalaciones de plomería'),
(5, 'Electricidad', 'Materiales eléctricos como cables y enchufes'),
(6, 'Construcción', 'Materiales para construcción como cemento y varillas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `email`, `direccion`) VALUES
(1, 'Carlos López', '5551234567', 'carlos@email.com', 'Calle 10 No. 20'),
(2, 'María Rodríguez', '5559876543', 'maria@email.com', 'Avenida 5 No. 15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedidos`
--

CREATE TABLE `detalles_pedidos` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `detalles_pedidos`
--

INSERT INTO `detalles_pedidos` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 1, 1, 3000.00),
(2, 1, 2, 5, 600.00),
(3, 2, 2, 2, 600.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 1, 1, 3000.00, 3000.00),
(2, 1, 8, 1, 59000.00, 59000.00),
(3, 1, 15, 1, 15000.00, 15000.00),
(4, 1, 42, 1, 600.00, 600.00),
(5, 2, 29, 1, 25000.00, 25000.00),
(6, 2, 36, 1, 7500.00, 7500.00),
(7, 2, 19, 2, 2000.00, 4000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `id_metodo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `metodo_envio` varchar(50) NOT NULL,
  `direccion_envio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_usuario`, `fecha`, `total`, `metodo_pago`, `metodo_envio`, `direccion_envio`) VALUES
(1, 1, '2025-07-05 10:00:00', 3900.00, 'efectivo', 'domicilio', 'Calle Principal 123, Ciudad, CP 12345'),
(2, 1, '2025-07-04 15:30:00', 1200.00, 'tarjeta', 'recoger', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos_online`
--

CREATE TABLE `pedidos_online` (
  `id_pedido_online` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `fecha_pedido` datetime NOT NULL,
  `estado` enum('pendiente','procesando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `direccion_envio` text NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `metodo_envio` varchar(50) DEFAULT 'efectivo'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedidos_online`
--

INSERT INTO `pedidos_online` (`id_pedido_online`, `id_cliente`, `fecha_pedido`, `estado`, `direccion_envio`, `metodo_pago`, `total`, `metodo_envio`) VALUES
(1, 1, '2025-06-28 13:00:00', 'pendiente', '{\"tipo\": \"domicilio\", \"detalles\": {\"calle\": \"Calle 10 No. 20\"}}', 'tarjeta', 80100.00, 'tarjeta'),
(2, 2, '2025-06-28 13:15:00', 'procesando', '{\"tipo\": \"recoger\", \"detalles\": {}}', 'efectivo', 36500.00, 'efectivo'),
(3, NULL, '2025-07-03 16:45:27', 'pendiente', '{\"tipo\":\"domicilio\",\"detalles\":{\"calle\":\"semu\",\"ciudad\":\"malabo\",\"codigo_postal\":\"240\"}}', 'efectivo', 69159.80, 'efectivo'),
(4, NULL, '2025-07-03 17:31:51', 'pendiente', '{\"tipo\":\"domicilio\",\"detalles\":{\"calle\":\"san valentin\",\"ciudad\":\"malabo\",\"codigo_postal\":\"240\"}}', 'tarjeta', 52000.00, 'tarjeta'),
(5, NULL, '2025-07-03 18:01:19', 'pendiente', '{\"tipo\":\"domicilio\",\"detalles\":{\"calle\":\"elanguema\",\"ciudad\":\"bata\",\"codigo_postal\":\"453\"}}', 'paypal', 164000.00, 'paypal'),
(6, NULL, '2025-07-03 19:41:03', 'pendiente', '{\"tipo\":\"domicilio\",\"detalles\":{\"calle\":\"semu\",\"ciudad\":\"espa\\u00f1a\",\"codigo_postal\":\"1224\"}}', 'efectivo', 133000.00, 'efectivo'),
(7, NULL, '2025-07-06 05:37:13', 'pendiente', '{\"tipo\":\"domicilio\",\"detalles\":{\"calle\":\"mirador\",\"ciudad\":\"mexico\",\"codigo_postal\":\"8754\"}}', 'efectivo', 21500.00, 'efectivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `stock_minimo` int(11) NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `id_categoria`, `id_proveedor`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `stock_minimo`) VALUES
(1, 1, 1, 'Martillo', 'Martillo de acero 16 oz', 3000.00, 100, 'images/Martillo.png', 10),
(2, 1, 1, 'Destornillador Phillips', 'Destornillador de punta estrella 6\"', 3500.00, 150, 'images/Destornillador Phillips.png', 10),
(3, 1, 1, 'Llave Inglesa', 'Llave ajustable 8\"', 7500.00, 80, 'images/Llave Inglesa.png', 10),
(4, 1, 1, 'Cinta Métrica', 'Cinta métrica de 5m', 4500.00, 120, 'images/Cinta Métrica.png', 10),
(5, 1, 1, 'Alicate de Punta Fina', 'Alicate de precisión 6\"', 6000.00, 90, 'images/Alicate de Punta Fina.png', 10),
(6, 1, 1, 'Serrucho', 'Serrucho de madera 18\"', 8500.00, 70, 'images/Serrucho.png', 10),
(7, 1, 1, 'Nivel de Burbuja', 'Nivel de 24\" para construcción', 6500.00, 60, 'images/Nivel de Burbuja.png', 10),
(8, 2, 1, 'Taladro Eléctrico', 'Taladro inalámbrico 18V', 59000.00, 30, 'images/Taladro Eléctrico.png', 10),
(9, 2, 1, 'Sierra Circular', 'Sierra eléctrica 7\"', 72000.00, 25, 'images/Sierra Circular.png', 10),
(10, 2, 1, 'Lijadora Orbital', 'Lijadora eléctrica 5\"', 39000.00, 40, 'images/Lijadora Orbital.png', 10),
(11, 2, 1, 'Esmeril Angular', 'Esmeril de 4.5\"', 45000.00, 35, 'images/Esmeril Angular.png', 10),
(12, 2, 1, 'Pistola de Calor', 'Pistola térmica 1500W', 27000.00, 50, 'images/Pistola de Calor.png', 10),
(13, 2, 1, 'Taladro Percutor', 'Taladro con percusión 13mm', 57000.00, 20, 'images/Taladro Percutor.png', 10),
(14, 2, 1, 'Sierra Caladora', 'Sierra eléctrica para cortes precisos', 42000.00, 30, 'images/Sierra Caladora.png', 10),
(15, 3, 2, 'Pintura Blanca', 'Pintura acrílica 1 galón', 15000.00, 50, 'images/Pintura Blanca.png', 10),
(16, 3, 2, 'Pintura Roja', 'Pintura acrílica 1 galón', 16500.00, 40, 'images/Pintura Roja.png', 10),
(17, 3, 2, 'Pintura Azul', 'Pintura acrílica 1 galón', 15500.00, 45, 'images/Pintura Azul.png', 10),
(18, 3, 2, 'Rodillo de Pintar', 'Rodillo de 9\" para pintura', 5000.00, 100, 'images/Rodillo de Pintar.png', 10),
(19, 3, 2, 'Brocha 2\"', 'Brocha para pintura', 2000.00, 150, 'images/Brocha 2\".png', 10),
(20, 3, 2, 'Pintura Impermeabilizante', 'Pintura para techos 1 galón', 21000.00, 30, 'images/Pintura Impermeabilizante.png', 10),
(21, 3, 2, 'Diluyente', 'Diluyente para pintura 1 litro', 6000.00, 60, 'images/Diluyente.png', 10),
(22, 4, 1, 'Tubo PVC', 'Tubo PVC 1/2 pulgada', 2250.00, 200, 'images/Tubo PVC.png', 10),
(23, 4, 1, 'Codo PVC 90°', 'Codo PVC 1/2 pulgada', 900.00, 300, 'images/Codo PVC 90°.png', 10),
(24, 4, 1, 'Llave de Paso', 'Válvula de bola 1/2\"', 7200.00, 80, 'images/Llave de Paso.png', 10),
(25, 4, 1, 'Tubería Cobre', 'Tubo de cobre 3/4\"', 9000.00, 100, 'images/Tubería Cobre.png', 10),
(26, 4, 1, 'Conector PVC', 'Conector recto PVC 1/2\"', 1200.00, 250, 'images/Conector PVC.png', 10),
(27, 4, 1, 'Sifón Flexible', 'Sifón para lavabo', 5250.00, 90, 'images/Sifón Flexible.png', 10),
(28, 4, 1, 'Teflón', 'Cinta de teflón para roscas', 750.00, 500, 'images/Teflón.png', 10),
(29, 5, 1, 'Cable Eléctrico', 'Cable 12 AWG 100m', 25000.00, 80, 'images/Cable Eléctrico.png', 10),
(30, 5, 1, 'Enchufe Doble', 'Enchufe de pared 110V', 4000.00, 120, 'images/Enchufe Doble.png', 10),
(31, 5, 1, 'Interruptor Simple', 'Interruptor de luz 10A', 2500.00, 150, 'images/Interruptor Simple.png', 10),
(32, 5, 1, 'Cinta Aislante', 'Cinta aislante negra 10m', 1500.00, 200, 'images/Cinta Aislante.png', 10),
(33, 5, 1, 'Toma Corriente', 'Toma de corriente 3 salidas', 5000.00, 100, 'images/Toma Corriente.png', 10),
(34, 5, 1, 'Cable Coaxial', 'Cable coaxial RG6 100m', 18000.00, 60, 'images/Cable Coaxial.png', 10),
(35, 5, 1, 'Breaker 20A', 'Interruptor termomagnético 20A', 9000.00, 70, 'images/Breaker 20A.png', 10),
(36, 6, 1, 'Cemento', 'Saco de cemento 50kg', 7500.00, 150, 'images/Cemento.png', 10),
(37, 6, 1, 'Arena', 'Metro cúbico de arena fina', 15000.00, 100, 'images/Arena.png', 10),
(38, 6, 1, 'Ladrillo', 'Ladrillo de arcilla 10x20cm', 300.00, 1000, 'images/Ladrillo.png', 10),
(39, 6, 1, 'Varilla de Acero', 'Varilla corrugada 3/8\"', 4800.00, 200, 'images/Varilla de Acero.png', 10),
(40, 6, 1, 'Grava', 'Metro cúbico de grava', 18000.00, 80, 'images/Grava.png', 10),
(41, 6, 1, 'Yeso', 'Saco de yeso 25kg', 6000.00, 120, 'images/Yeso.png', 10),
(42, 6, 1, 'Bloque de Concreto', 'Bloque de concreto 15x20x40cm', 600.00, 500, 'images/Bloque de Concreto.png', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `contacto` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre`, `contacto`, `telefono`, `email`, `direccion`) VALUES
(1, 'FerreDistribuciones', 'Juan Pérez', '1234567890', 'juan@ferre.com', 'Calle Principal 123'),
(2, 'Pinturas SA', 'Ana Gómez', '0987654321', 'ana@pinturas.com', 'Avenida Central 456');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sucursales`
--

CREATE TABLE `sucursales` (
  `id_sucursal` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('admin','repartidor','vendedor') NOT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `contrasena`, `rol`, `fecha_creacion`) VALUES
(1, 'Admin Principal', 'admin@ferreteria.com', '$2y$10$examplehashedpassword', '', '2025-07-03 15:00:00'),
(2, 'Vendedor Juan', 'juan@ferreteria.com', '$2y$10$examplehashedpassword', 'vendedor', '2025-07-03 15:00:00'),
(3, 'Almacenista Ana', 'ana@ferreteria.com', '$2y$10$examplehashedpassword', '', '2025-07-03 15:00:00'),
(4, 'blas', 'blasti@gmail.com', '$2y$10$S/xvRhserrkKxlg/m1SOX.47FzLAtb0RlUWBQ6EjuEV/P1Wu89e1S', 'vendedor', '2025-07-03 15:24:39'),
(5, 'emilio', 'emilio@gmail.com', '$2y$10$ZpW8leENVNzJYz2LMEj3VeDDLG9skWFwgapWxpdaeWqaUHT2MUkWy', 'admin', '2025-07-03 17:48:12'),
(6, 'Admin', 'admin@benco.com', '$2y$10$...', '', '2025-07-06 03:06:10'),
(8, 'arcangel', 'arca@gmail.com', 'kukusalomon', 'repartidor', '2025-07-06 13:36:51'),
(9, 'arcangel', 'aarca@gmail.com', '$2y$10$EDYnzrlBGCilJcBojgpqbuYuZM6y8OZZ.5kd4hXhjun90DpXFKLwm', 'repartidor', '2025-07-06 13:43:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_pedido_online` int(11) DEFAULT NULL,
  `fecha_venta` datetime NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_cliente`, `id_usuario`, `id_pedido_online`, `fecha_venta`, `total`) VALUES
(1, 1, 2, 1, '2025-06-28 13:00:00', 80100.00),
(2, 2, 2, 2, '2025-06-28 13:15:00', 36500.00),
(3, NULL, 4, 3, '0000-00-00 00:00:00', 69159.80),
(4, NULL, 4, 4, '0000-00-00 00:00:00', 52000.00),
(5, NULL, 4, 5, '0000-00-00 00:00:00', 164000.00),
(6, NULL, 5, 6, '0000-00-00 00:00:00', 133000.00),
(7, NULL, 5, 7, '0000-00-00 00:00:00', 21500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_diarias`
--

CREATE TABLE `ventas_diarias` (
  `id_venta` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha` datetime NOT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD PRIMARY KEY (`id_metodo`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `pedidos_online`
--
ALTER TABLE `pedidos_online`
  ADD PRIMARY KEY (`id_pedido_online`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  ADD PRIMARY KEY (`id_sucursal`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_pedido_online` (`id_pedido_online`);

--
-- Indices de la tabla `ventas_diarias`
--
ALTER TABLE `ventas_diarias`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  MODIFY `id_metodo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pedidos_online`
--
ALTER TABLE `pedidos_online`
  MODIFY `id_pedido_online` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  MODIFY `id_sucursal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `ventas_diarias`
--
ALTER TABLE `ventas_diarias`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD CONSTRAINT `detalles_pedidos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `detalles_pedidos_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `pedidos_online`
--
ALTER TABLE `pedidos_online`
  ADD CONSTRAINT `pedidos_online_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE SET NULL;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_ibfk_3` FOREIGN KEY (`id_pedido_online`) REFERENCES `pedidos_online` (`id_pedido_online`) ON DELETE SET NULL;

--
-- Filtros para la tabla `ventas_diarias`
--
ALTER TABLE `ventas_diarias`
  ADD CONSTRAINT `ventas_diarias_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
