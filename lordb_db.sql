-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-06-2017 a las 19:09:52
-- Versión del servidor: 10.1.21-MariaDB
-- Versión de PHP: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `mediaex1_lordb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(255) NOT NULL,
  `descripcion_categoria` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `descripcion_categoria`, `date_added`) VALUES
(2, 'Caballeros', 'Ropas para caballeros', '2016-12-19 00:00:00'),
(1, 'Damas', 'Ropas para damas', '2016-12-19 21:06:37'),
(3, 'Accesorios', 'Accesorios', '2016-12-19 21:06:39'),
(4, 'General', 'General', '2017-05-04 22:31:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial`
--

CREATE TABLE `historial` (
  `id_historial` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `nota` varchar(255) NOT NULL,
  `referencia` varchar(100) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `ubicacion` varchar(10) CHARACTER SET utf8 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `historial`
--

INSERT INTO `historial` (`id_historial`, `id_producto`, `user_id`, `fecha`, `nota`, `referencia`, `cantidad`, `ubicacion`) VALUES
(1, 1, 1, '2017-05-17 18:56:39', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 0, '-'),
(2, 2, 1, '2017-05-17 18:56:39', 'Resta auto. de 3.00 de la tienda segun el picking list', 'Picking Ajust.', 39, 'A56'),
(3, 3, 1, '2017-05-17 18:56:39', 'Resta auto. de 3.00 de la tienda segun el picking list', 'Picking Ajust.', 50, 'A62'),
(4, 4, 1, '2017-05-17 18:56:39', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 0, '-'),
(5, 5, 1, '2017-05-17 18:56:39', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 0, '-'),
(6, 6, 1, '2017-05-17 18:56:39', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 7, 'TB-F 01'),
(7, 7, 1, '2017-05-17 18:56:39', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 1, 'LA-01'),
(8, 8, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 0, '-'),
(9, 9, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 20, 'LD-01'),
(10, 10, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 38, 'A22'),
(12, 12, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 9, 'A10'),
(13, 11, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 4, 'A28'),
(14, 13, 1, '2017-05-17 18:56:40', 'Resta auto. de 1.00 de la tienda segun el picking list', 'Picking Ajust.', 14, 'A55'),
(15, 14, 1, '2017-05-17 18:56:40', 'Resta auto. de 4.00 de la tienda segun el picking list', 'Picking Ajust.', 20, 'A34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id_producto` int(11) NOT NULL,
  `codigo_producto` varchar(20) NOT NULL,
  `nombre_producto` char(255) NOT NULL,
  `date_added` datetime NOT NULL,
  `precio_producto` double NOT NULL,
  `stock` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `ubicacion` varchar(10) NOT NULL,
  `msrp` double NOT NULL,
  `xmayor` double NOT NULL,
  `tienda` int(11) NOT NULL,
  `img` varchar(70) NOT NULL,
  `total` int(11) NOT NULL,
  `size` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id_producto`, `codigo_producto`, `nombre_producto`, `date_added`, `precio_producto`, `stock`, `id_categoria`, `ubicacion`, `msrp`, `xmayor`, `tienda`, `img`, `total`, `size`) VALUES
(1, '7103942937571', 'BLUSA TULLE R VERT S', '2017-05-17 17:13:17', 499, 4, 1, 'A04', 890, 0, 0, 'img/images/stock.png', 4, ''),
(2, '705776765329', 'JULIA VEST FLORAL NAR 2', '2017-05-17 17:13:17', 1499, 5, 1, 'A27', 5874.53, 616.15, 0, 'img/images/stock.png', 5, ''),
(3, '7103947995781', 'TULLE BLUSA AZUL MARINO M', '2017-05-17 17:13:17', 499, 6, 1, 'A27', 890, 0, 0, 'img/images/stock.png', 6, ''),
(4, '490201125495', 'XHILARATION R DORMIR AZUL L', '2017-05-17 17:13:18', 449, 9, 1, 'A30', 0, 0, 0, 'img/images/stock.png', 9, ''),
(5, '490201125501', 'XHILARATION R DORMIR AZUL XL', '2017-05-17 17:13:18', 449, 38, 1, 'A32', 0, 0, 0, 'img/images/stock.png', 38, ''),
(6, '490201125488', 'XHILARATION R DORMIR AZUL M', '2017-05-17 17:13:18', 449, 18, 1, 'A33', 799, 83.75, 0, 'img/images/stock.png', 18, ''),
(7, '7103944233541', 'ANGEL FA BLUSA ROS 1X', '2017-05-17 17:13:18', 499, 3, 1, 'A40', 600, 0, 0, 'img/images/stock.png', 3, ''),
(8, '888468065171', 'RENN VESTIDO NEGRO ENC XS', '2017-05-17 17:13:18', 1799, 12, 1, 'A41', 3290, 345.02, 2, 'img/images/stock.png', 12, ''),
(9, '706277199774', 'VESTIDO GALA DORA S:0', '2017-05-17 17:13:18', 3459, 2, 1, 'A51', 11515, 1207.7, 0, 'img/images/stock.png', 2, ''),
(10, '7103941260847', 'ANGEL FABR ABRIG GRIS 3X', '2017-05-17 17:13:18', 449, 7, 1, 'A52', 800, 0, 0, 'img/images/stock.png', 7, ''),
(11, '706277199750', 'VESTIDO GALA DORA S:8', '2017-05-17 17:13:18', 3459, 10, 1, 'A52', 11515, 1207.7, 0, 'img/images/stock.png', 10, ''),
(12, '490411110007', 'CHAMPION PANT CREMA 46', '2017-05-17 17:13:18', 499, 15, 1, 'A54', 1269, 133.05, 0, 'img/images/stock.png', 15, ''),
(13, '7103941265620', 'FTF BLUSA GRIS 1X', '2017-05-17 17:13:18', 299, 0, 1, 'A55', 850, 0, 0, 'img/images/stock.png', 0, ''),
(14, '7103948281449', 'ANGEL FABR ABRIG GRIS 1X', '2017-05-17 17:13:18', 449, 7, 1, 'A55', 800, 0, 0, 'img/images/stock.png', 7, ''),
(15, '7103941140606', 'FTF BLUSA ROJA 3X', '2017-05-17 17:13:18', 299, 0, 1, 'A56', 850, 0, 0, 'img/images/stock.png', 0, ''),
(16, '7103947827624', 'ANGEL FABR ABRIG GRIS 2X', '2017-05-17 17:13:18', 449, 4, 1, 'A56', 800, 0, 0, 'img/images/stock.png', 4, ''),
(17, '889776044308', 'R+J FALDA MODA NARANJA S', '2017-05-17 17:13:18', 699, 7, 1, 'A56', 2350, 246.43, 0, 'img/images/stock.png', 7, ''),
(18, '889776041864', 'R+J VESTS GRIS M', '2017-05-17 17:13:19', 1, 5, 1, 'A59', 2820, 295.73, 2, 'img/images/stock.png', 7, ''),
(19, '490430604266', 'HYBRID ABRIGO NAVIDE LT', '2017-05-17 17:13:19', 749, 11, 1, 'A60', 1551, 162.63, 0, 'img/images/stock.png', 11, ''),
(20, '7103942318134', 'FTF BLUSA GRIS 2X', '2017-05-17 17:13:19', 299, 0, 1, 'A62', 850, 0, 0, 'img/images/stock.png', 0, ''),
(21, '7103946184742', 'TORRID BLUSA NEGRA 4', '2017-05-17 17:13:19', 949, 0, 1, 'A64', 1300, 0, 0, 'img/images/stock.png', 0, ''),
(22, '7103942349305', 'SHORT PLUS GRIS 3X', '2017-05-17 17:13:19', 199, 1, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 1, ''),
(23, '7103947247606', 'SHORT PLUS GRIS 2X', '2017-05-17 17:13:19', 199, 3, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 3, ''),
(24, '7103941951097', 'SHORT PLUS VERDE 4X', '2017-05-17 17:13:19', 199, 3, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 3, ''),
(25, '7103949182400', 'SHORT PLUS VERDE XXL', '2017-05-17 17:13:19', 199, 4, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 4, ''),
(26, '7103941338850', 'SHORT PLUS VERDE 3X', '2017-05-17 17:13:19', 199, 5, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 5, ''),
(27, '7103944704669', 'SHORT PLUS VERDE 2X', '2017-05-17 17:13:19', 199, 6, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 6, ''),
(28, '7103947512803', 'SHORT PLUS GRIS 1X', '2017-05-17 17:13:19', 199, 7, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 7, ''),
(29, '7103942102160', 'SHORT PLUS AZUL 2X', '2017-05-17 17:13:19', 199, 8, 1, 'A66', 0, 0, 0, 'img/images/stock.png', 8, ''),
(30, '56551632061', 'ARTIC CAT BOTAS 11', '2017-05-17 17:13:19', 1999, 1, 2, 'B07', 3500, 0, 0, 'img/images/stock.png', 1, ''),
(31, '492380436270', 'XHILARATION BIKI TIGUER S', '2017-05-17 17:13:19', 499, 1, 1, 'LE-01', 846, 88.68, 0, 'img/images/stock.png', 1, ''),
(32, '492380412748', 'XHILARATION BIKINI NEG L', '2017-05-17 17:13:19', 499, 9, 1, 'LH-02', 705, 73.89, 0, 'img/images/stock.png', 9, ''),
(33, '490210033231', 'AVA & VIV MAXI SOL 3X', '2017-05-17 17:13:20', 449, 0, 1, '-', 1175, 123.19, 1, 'img/images/stock.png', 1, ''),
(34, '490210243098', 'AVA & VIV STRIPE AZUL 2X', '2017-05-17 17:13:20', 399, 0, 1, '-', 940, 98.54, 1, 'img/images/stock.png', 1, ''),
(35, '492140565868', 'CHAMPION BRA DEP AZU ES S', '2017-05-17 17:13:20', 649, 0, 1, '-', 799, 83.75, 1, 'img/images/stock.png', 1, ''),
(36, '492140570954', 'CHAMPION BRA MORADO L', '2017-05-17 17:13:20', 649, 0, 1, '-', 799, 83.75, 1, 'img/images/stock.png', 1, ''),
(37, '492140567534', 'CHAMPION BRA RAYA L', '2017-05-17 17:13:20', 649, 0, 1, '-', 940, 98.54, 1, 'img/images/stock.png', 1, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL COMMENT 'auto incrementing user_id of each user, unique index',
  `firstname` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `lastname` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `user_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'user''s name, unique',
  `user_password_hash` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'user''s password in salted and hashed format',
  `user_email` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'user''s email, unique',
  `date_added` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='user data';

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `user_name`, `user_password_hash`, `user_email`, `date_added`) VALUES
(1, 'demo', 'demo', 'demo', '$2y$10$UnxmxCOaxIj7t4l6LVtdlO33UzVT8ZX2wZ/vT92HlW1klsEk85UFe', 'demo@demo.com', '2017-05-06 01:30:12');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `historial`
--
ALTER TABLE `historial`
  ADD PRIMARY KEY (`id_historial`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `codigo_producto` (`codigo_producto`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT de la tabla `historial`
--
ALTER TABLE `historial`
  MODIFY `id_historial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;
--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=477;
--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'auto incrementing user_id of each user, unique index', AUTO_INCREMENT=5;
--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial`
--
ALTER TABLE `historial`
  ADD CONSTRAINT `fk_id_producto` FOREIGN KEY (`id_producto`) REFERENCES `products` (`id_producto`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
