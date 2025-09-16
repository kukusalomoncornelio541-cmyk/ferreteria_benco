-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-07-2025 a las 21:05:54
-- Versión del servidor: 10.1.36-MariaDB
-- Versión de PHP: 7.0.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
create database ferreteria_benco;
use ferreteria_benco;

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
  `descripcion` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `direccion` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `email`, `direccion`) VALUES
(1, 'Carlos López', '5551234567', 'carlos@email.com', 'Calle 10 No. 20'),
(2, 'María Rodríguez', '5559876543', 'maria@email.com', 'Avenida 5 No. 15');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 1, 1, '15.50', '15.50'),
(2, 1, 8, 1, '89.99', '89.99'),
(3, 1, 15, 1, '25.00', '25.00'),
(4, 1, 22, 1, '3.75', '3.75'),
(5, 2, 29, 1, '45.00', '45.00'),
(6, 2, 36, 1, '12.50', '12.50'),
(7, 2, 19, 2, '8.50', '17.00');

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
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `pedidos_online`
--

INSERT INTO `pedidos_online` (`id_pedido_online`, `id_cliente`, `fecha_pedido`, `estado`, `direccion_envio`, `metodo_pago`, `total`) VALUES
(1, 1, '2025-06-28 13:00:00', 'pendiente', 'Calle 10 No. 20', 'tarjeta_credito', '137.24'),
(2, 2, '2025-06-28 13:15:00', 'procesando', 'Avenida 5 No. 15', 'transferencia', '74.20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `id_categoria`, `id_proveedor`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`) VALUES
(1, 1, 1, 'Martillo', 'Martillo de acero 16 oz', '15.50', 100, 'images/martillo.jpg'),
(2, 1, 1, 'Destornillador Phillips', 'Destornillador de punta estrella 6\"', '5.75', 150, 'images/destornillador.jpg'),
(3, 1, 1, 'Llave Inglesa', 'Llave ajustable 8\"', '12.30', 80, 'images/llave_inglesa.jpg'),
(4, 1, 1, 'Cinta Métrica', 'Cinta métrica de 5m', '7.20', 120, 'images/cinta_metrica.jpg'),
(5, 1, 1, 'Alicate de Punta Fina', 'Alicate de precisión 6\"', '9.90', 90, 'images/alicate.jpg'),
(6, 1, 1, 'Serrucho', 'Serrucho de madera 18\"', '14.25', 70, 'images/serrucho.jpg'),
(7, 1, 1, 'Nivel de Burbuja', 'Nivel de 24\" para construcción', '10.50', 60, 'images/nivel.jpg'),
(8, 2, 1, 'Taladro Eléctrico', 'Taladro inalámbrico 18V', '89.99', 30, 'images/taladro.jpg'),
(9, 2, 1, 'Sierra Circular', 'Sierra eléctrica 7\"', '120.00', 25, 'images/sierra_circular.jpg'),
(10, 2, 1, 'Lijadora Orbital', 'Lijadora eléctrica 5\"', '65.50', 40, 'images/lijadora.jpg'),
(11, 2, 1, 'Esmeril Angular', 'Esmeril de 4.5\"', '75.00', 35, 'images/esmeril.jpg'),
(12, 2, 1, 'Pistola de Calor', 'Pistola térmica 1500W', '45.00', 50, 'images/pistola_calor.jpg'),
(13, 2, 1, 'Taladro Percutor', 'Taladro con percusión 13mm', '95.00', 20, 'images/taladro_percutor.jpg'),
(14, 2, 1, 'Sierra Caladora', 'Sierra eléctrica para cortes precisos', '70.00', 30, 'images/sierra_caladora.jpg'),
(15, 3, 2, 'Pintura Blanca', 'Pintura acrílica 1 galón', '25.00', 50, 'images/pintura_blanca.jpg'),
(16, 3, 2, 'Pintura Roja', 'Pintura acrílica 1 galón', '27.50', 40, 'images/pintura_roja.jpg'),
(17, 3, 2, 'Pintura Azul', 'Pintura acrílica 1 galón', '26.00', 45, 'images/pintura_azul.jpg'),
(18, 3, 2, 'Rodillo de Pintar', 'Rodillo de 9\" para pintura', '8.50', 100, 'images/rodillo.jpg'),
(19, 3, 2, 'Brocha 2\"', 'Brocha para pintura', '3.50', 150, 'images/brocha.jpg'),
(20, 3, 2, 'Pintura Impermeabilizante', 'Pintura para techos 1 galón', '35.00', 30, 'images/pintura_impermeabilizante.jpg'),
(21, 3, 2, 'Diluyente', 'Diluyente para pintura 1 litro', '10.00', 60, 'images/diluyente.jpg'),
(22, 4, 1, 'Tubo PVC', 'Tubo PVC 1/2 pulgada', '3.75', 200, 'images/tubo_pvc.jpg'),
(23, 4, 1, 'Codo PVC 90°', 'Codo PVC 1/2 pulgada', '1.50', 300, 'images/codo_pvc.jpg'),
(24, 4, 1, 'Llave de Paso', 'Válvula de bola 1/2\"', '12.00', 80, 'images/llave_paso.jpg'),
(25, 4, 1, 'Tubería Cobre', 'Tubo de cobre 3/4\"', '15.00', 100, 'images/tuberia_cobre.jpg'),
(26, 4, 1, 'Conector PVC', 'Conector recto PVC 1/2\"', '2.00', 250, 'images/conector_pvc.jpg'),
(27, 4, 1, 'Sifón Flexible', 'Sifón para lavabo', '8.75', 90, 'images/sifon.jpg'),
(28, 4, 1, 'Teflón', 'Cinta de teflón para roscas', '1.20', 500, 'images/teflon.jpg'),
(29, 5, 1, 'Cable Eléctrico', 'Cable 12 AWG 100m', '45.00', 80, 'images/cable_electrico.jpg'),
(30, 5, 1, 'Enchufe Doble', 'Enchufe de pared 110V', '6.50', 120, 'images/enchufe.jpg'),
(31, 5, 1, 'Interruptor Simple', 'Interruptor de luz 10A', '4.00', 150, 'images/interruptor.jpg'),
(32, 5, 1, 'Cinta Aislante', 'Cinta aislante negra 10m', '2.50', 200, 'images/cinta_aislante.jpg'),
(33, 5, 1, 'Toma Corriente', 'Toma de corriente 3 salidas', '8.00', 100, 'images/toma_corriente.jpg'),
(34, 5, 1, 'Cable Coaxial', 'Cable coaxial RG6 100m', '30.00', 60, 'images/cable_coaxial.jpg'),
(35, 5, 1, 'Breaker 20A', 'Interruptor termomagnético 20A', '15.00', 70, 'images/breaker.jpg'),
(36, 6, 1, 'Cemento', 'Saco de cemento 50kg', '12.50', 150, 'images/cemento.jpg'),
(37, 6, 1, 'Arena', 'Metro cúbico de arena fina', '25.00', 100, 'images/arena.jpg'),
(38, 6, 1, 'Ladrillo', 'Ladrillo de arcilla 10x20cm', '0.50', 1000, 'images/ladrillo.jpg'),
(39, 6, 1, 'Varilla de Acero', 'Varilla corrugada 3/8\"', '8.00', 200, 'images/varilla.jpg'),
(40, 6, 1, 'Grava', 'Metro cúbico de grava', '30.00', 80, 'images/grava.jpg'),
(41, 6, 1, 'Yeso', 'Saco de yeso 25kg', '10.00', 120, 'images/yeso.jpg'),
(42, 6, 1, 'Bloque de Concreto', 'Bloque de concreto 15x20x40cm', '1.50', 500, 'images/bloque_concreto.jpg');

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
  `direccion` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre`, `contacto`, `telefono`, `email`, `direccion`) VALUES
(1, 'FerreDistribuciones', 'Juan Pérez', '1234567890', 'juan@ferre.com', 'Calle Principal 123'),
(2, 'Pinturas SA', 'Ana Gómez', '0987654321', 'ana@pinturas.com', 'Avenida Central 456');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('administrador','vendedor','almacenista') NOT NULL,
  `fecha_creacion` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `contrasena`, `rol`, `fecha_creacion`) VALUES
(1, 'Admin Principal', 'admin@ferreteria.com', 'contrasena_segura', 'administrador', '2025-07-02 19:50:05'),
(2, 'Vendedor Juan', 'juan@ferreteria.com', 'contrasena123', 'vendedor', '2025-07-02 19:50:05'),
(3, 'Almacenista Ana', 'ana@ferreteria.com', 'almacen456', 'almacenista', '2025-07-02 19:50:05');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_cliente`, `id_usuario`, `id_pedido_online`, `fecha_venta`, `total`) VALUES
(1, 1, 2, 1, '2025-06-28 13:00:00', '137.24'),
(2, 2, 2, 2, '2025-06-28 13:15:00', '74.20');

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
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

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
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `pedidos_online`
--
ALTER TABLE `pedidos_online`
  MODIFY `id_pedido_online` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `pedidos_online`
--
ALTER TABLE `pedidos_online`
  ADD CONSTRAINT `pedidos_online_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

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
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `ventas_ibfk_3` FOREIGN KEY (`id_pedido_online`) REFERENCES `pedidos_online` (`id_pedido_online`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
