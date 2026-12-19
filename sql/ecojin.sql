-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-12-2026 a las 16:28:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ecojin`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(9, 'Accesorios'),
(5, 'Ambientación'),
(6, 'Cuidado personal'),
(1, 'Eco-Jin'),
(2, 'Hogar'),
(3, 'Lavandería'),
(8, 'Mascotas'),
(7, 'Perfumería y belleza'),
(4, 'Utensilios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas_pedido`
--

CREATE TABLE `lineas_pedido` (
  `id_linea` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(6,2) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `lineas_pedido`
--

INSERT INTO `lineas_pedido` (`id_linea`, `cantidad`, `precio`, `id_pedido`, `id_producto`) VALUES
(1, 1, 9.00, 1, 11),
(2, 1, 11.00, 1, 8),
(3, 1, 16.45, 1, 6),
(4, 1, 9.00, 2, 11),
(5, 1, 25.25, 2, 7),
(6, 1, 17.55, 2, 1),
(7, 1, 9.00, 3, 11),
(8, 1, 25.25, 3, 7),
(9, 1, 4.51, 3, 9),
(10, 1, 9.00, 4, 11),
(11, 1, 9.00, 5, 11),
(12, 1, 9.00, 6, 11),
(13, 1, 8.95, 7, 10),
(14, 1, 25.25, 8, 7),
(15, 2, 16.45, 9, 6),
(16, 1, 25.25, 9, 7),
(17, 1, 9.00, 10, 11),
(18, 1, 13.95, 10, 4),
(19, 1, 19.99, 10, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `estado` enum('pendiente','preparado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `total` decimal(8,2) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `fecha`, `estado`, `total`, `id_usuario`) VALUES
(1, '2026-11-21 09:37:39', 'pendiente', 36.45, 1),
(2, '2026-11-21 10:16:07', 'pendiente', 51.80, 1),
(3, '2026-11-21 10:18:55', 'pendiente', 38.76, 1),
(4, '2026-11-21 10:24:57', 'pendiente', 9.00, 1),
(5, '2026-11-21 10:25:26', 'pendiente', 9.00, 1),
(6, '2026-11-21 10:29:45', 'pendiente', 9.00, 1),
(7, '2026-11-21 10:31:08', 'pendiente', 8.95, 1),
(8, '2026-11-21 10:32:25', 'pendiente', 25.25, 1),
(9, '2026-11-22 09:37:25', 'pendiente', 58.15, 1),
(10, '2026-11-24 16:54:15', 'pendiente', 42.94, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(6,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `id_categoria` int(11) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `imagen`, `stock`, `id_categoria`, `activo`) VALUES
(1, 'Eco Jin óleo', 'Para muebles claros, reparador, restaurador, abrillantador', 17.55, 'ecojin_oleo_claro.jpg', 10, 1, 1),
(2, 'Fresh Atlantis', 'Fregasuelos efecto ambientador', 19.99, 'fregasuelos_azul_elixir.jpg', 8, 2, 1),
(3, 'Lavavajillas Chronos', 'Lavavajillas manual ultraconcentrado', 6.55, 'lavavajilla_chronos_black.jpg', 15, 2, 1),
(4, 'Pack 3 bolsas de basura', 'Tamaños 120L - 60 L - 30 L, iguales o combinadas', 13.95, 'bolsas_basura.jpg', 24, 2, 1),
(5, 'Detergente Laboncler', 'Líquido con fresco aroma marino', 16.45, 'detergente_laboncler.jpg', 22, 3, 1),
(6, 'Suavizante', 'Líquido con aroma a coco y vainilla', 16.45, 'suavizante_coco_vainilla.jpg', 18, 3, 1),
(7, 'Combo escobero', 'La mayor calidad de escobas para tu hogar', 25.25, 'combo_escobero.jpg', 19, 4, 1),
(8, 'Cubo plegable', 'Calidad increíble, resistencia a químicos, fácil y rápido de plegar', 11.00, 'cubo_plegable.jpg', 25, 4, 1),
(9, 'Bálsamo labial', 'Regenera, suaviza y nutre protegiendo tus labios', 4.51, 'balsamo_labial_frambuesa.jpg', 14, 6, 1),
(10, 'Jabón de aloe vera', 'Calma y repara', 8.95, 'jabon_aloe_vera.jpg', 19, 6, 1),
(11, 'Body Mist Acapulco Beach', 'Suavidad para tu piel', 9.00, 'body_mist_acapulco_beach.jpg', 27, 7, 1),
(12, 'Tramontanna White', 'Champú para mascotas de pelo blanco', 19.95, 'champu_perro_tramontanna_white.jpg', 22, 8, 1),
(13, 'Crema solar Ecojin', 'Crema solar con alta protección 50+', 26.50, NULL, 25, 6, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellidos`, `email`, `password`, `telefono`, `rol`, `fecha_registro`) VALUES
(1, 'Ana', 'López García', 'ana@gmail.com', '$2y$10$vnJrALvelXsVghmDZg1/1.CBIyERc6fgL2TVzbGvkZJqusczqK4re', '658954512', 'cliente', '2026-11-16 13:43:20'),
(2, 'Mary Carmen', 'Fuentes', 'admin@ecojin.com', '$2y$10$jQTrx8PeBQxbMX8vjFndLOCpV/X/G5OP3pxurELok1Ks0oNWPWo1K', '634712870', 'admin', '2026-11-17 10:29:36'),
(3, 'Isabel', 'Molero', 'isabel@gmail.com', '$2y$10$gYP29JX1gnGPCHqmrk.ABeWcm1EConImryrVwM80yXVPpOfeew0ma', '680993791', 'cliente', '2026-11-24 16:53:14');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `lineas_pedido`
--
ALTER TABLE `lineas_pedido`
  ADD PRIMARY KEY (`id_linea`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `lineas_pedido`
--
ALTER TABLE `lineas_pedido`
  MODIFY `id_linea` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `lineas_pedido`
--
ALTER TABLE `lineas_pedido`
  ADD CONSTRAINT `lineas_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `lineas_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
