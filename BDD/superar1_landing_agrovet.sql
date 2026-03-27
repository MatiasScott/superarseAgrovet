-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 18-02-2026 a las 15:02:33
-- Versión del servidor: 8.0.45
-- Versión de PHP: 8.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `superar1_landing_agrovet`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `participantes`
--

CREATE TABLE `participantes` (
  `id` int UNSIGNED NOT NULL,
  `nombre_completo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_completo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_entrada` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `participantes`
--

INSERT INTO `participantes` (`id`, `nombre_completo`, `apellido_completo`, `email`, `tipo_entrada`, `fecha_registro`) VALUES
(24, 'Mishell', 'Sandoval', 'mishell2001sandoval@gmail.com', 'Academico', '2026-01-29 19:07:44'),
(25, 'Stalin', 'Criollo', 'stalin.criollo@superarse.edu.ec', 'Academico', '2026-01-29 21:49:25'),
(26, 'Evelyn Sofía', 'Sarango Flores', 'evelyn.sarango@superarse.edu.ec', 'Academico', '2026-01-30 01:57:14'),
(27, 'Micaela del Carmen', 'Gomez Ramos', 'micaela.gomez@superarse.edu.ec', 'Academico', '2026-01-30 17:29:38'),
(28, 'cristina', 'salazar', 'cristinasalazar1contabilidad@gmail.com', 'Academico', '2026-01-30 18:54:51'),
(29, 'JONATHAN FERNANDO', 'LARGO IÑIGUEZ', 'jonathan.largo@superarse.edu.ec', 'Academico', '2026-01-30 19:24:12'),
(30, 'Edwin Sebastián', 'Pichucho Paredes', 'edwin.pichucho@superarse.edu.ec', 'Academico', '2026-01-30 21:51:57'),
(31, 'Jean Carlo', 'Toapanta Pachacama', 'jean.toapanta@superarse.edu.ec', 'Academico', '2026-02-01 00:17:20'),
(32, 'PATRICIA TERESA', 'COELLO MERINO', 'patricia.coello@superarse.edu.ec', 'Academico', '2026-02-02 13:53:08'),
(33, 'José', 'Casa', 'jose_rvc@hotmail.com', 'Academico', '2026-02-03 01:24:09'),
(34, 'Anthony', 'Chullca', 'anthony.chullca@superarse.edu.ec', 'Academico', '2026-02-04 16:54:14'),
(35, 'Edwin Francisco', 'Medrano Fierro', 'edwin.medrano@superarse.edu.ec', 'Academico', '2026-02-04 20:05:05'),
(36, 'Sarahí', 'Herrera', 'katherin.herrera@superarse.edu.ec', 'Academico', '2026-02-04 22:21:39'),
(37, 'Natalia', 'Robles', 'natyrobles.pereira@gmail.com', 'Academico', '2026-02-05 00:56:18'),
(38, 'Emerson', 'Orellana', 'emeralex56@gmail.com', 'Academico', '2026-02-05 17:11:40'),
(39, 'Anderson Steven', 'Iza Narvaez', 'anderiza13@gmail.com', 'Academico', '2026-02-05 17:21:12'),
(40, 'Henry', 'Jara', 'henry.jara@superarse.edu.ec', 'Academico', '2026-02-05 21:27:54'),
(41, 'Chiara', 'Barahona', 'chiara.barahona@superarse.edu.ec', 'Academico', '2026-02-05 22:35:19'),
(42, 'Eymi', 'Haro', 'eymi.haro@superarse.edu.ec', 'Academico', '2026-02-06 15:07:45'),
(43, 'Daniela', 'Valencia', 'emi.dani0426@gmail.com', 'Academico', '2026-02-06 21:33:42'),
(44, 'Valeria', 'Vega', 'leyni.vega@superarse.edu.ec', 'Academico', '2026-02-06 21:38:38'),
(45, 'Josselyn Dayana', 'Escobar Cárdenas', 'josselyn.escobar@superarse.edu.ec', 'Academico', '2026-02-09 01:23:15'),
(46, 'Karina Mikaela', 'Molina Marcillo', 'Mikaelamolina54@gmail.com', 'Academico', '2026-02-09 13:45:06'),
(47, 'Nahomi', 'Villamarin', 'nahomi.villamarin@superarse.edu.ec', 'Academico', '2026-02-10 13:33:28'),
(48, 'Jimmy', 'Berrones', 'jimmyberrones03@gmail.com', 'Academico', '2026-02-10 13:37:15'),
(49, 'Nina', 'Munarco', 'nina.munarco@superarse.edu.ec', 'Academico', '2026-02-10 14:17:21'),
(50, 'STEFANY', 'QUISHPI', 'stefany.quishpi@superarse.edu.ec', 'Academico', '2026-02-10 14:26:32'),
(51, 'Magaly Abigail', 'Pachacama Chiguano', 'magaly.pachacama@superarse.edu.ec', 'Academico', '2026-02-10 14:38:35'),
(52, 'Brisa', 'Sevilla', 'brisa.sevilla@superarse.edu.ec', 'Academico', '2026-02-10 22:46:04'),
(53, 'Estefany Liseth', 'Criollo Conlago', 'estefany.criollo@superarse.edu.ec', 'Academico', '2026-02-11 01:16:37'),
(54, 'JEREMY', 'AGUILAR', 'Jeremy.aguilar@superarse.edu.ec', 'Academico', '2026-02-12 14:09:48'),
(55, 'Catalina', 'Solis', 'naomi.solis@superarse.edu.ec', 'Academico', '2026-02-12 18:10:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transacciones`
--

CREATE TABLE `transacciones` (
  `id` int UNSIGNED NOT NULL,
  `participante_id` int UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `comprobante_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
  `fecha_transaccion` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `transacciones`
--

INSERT INTO `transacciones` (`id`, `participante_id`, `monto`, `comprobante_url`, `estado`, `fecha_transaccion`) VALUES
(19, 24, 35.00, '/uploads/1769713664_697bb00041308.jpg', 'PENDIENTE', '2026-01-29 19:07:44'),
(20, 25, 35.00, '/uploads/1769723365_697bd5e5a1c75.jpg', 'PENDIENTE', '2026-01-29 21:49:25'),
(21, 26, 35.00, '/uploads/1769738234_697c0ffaf26cb.jpeg', 'PENDIENTE', '2026-01-30 01:57:14'),
(22, 27, 35.00, '/uploads/1769794175_697cea7fe7c41.jpg', 'PENDIENTE', '2026-01-30 17:29:38'),
(23, 28, 35.00, '/uploads/1769799291_697cfe7b3d1c5.jpg', 'PENDIENTE', '2026-01-30 18:54:51'),
(24, 29, 35.00, '/uploads/1769801052_697d055c1c839.jpeg', 'APROBADO', '2026-01-30 19:24:12'),
(25, 30, 35.00, '/uploads/1769809917_697d27fd5b76e.jpeg', 'APROBADO', '2026-01-30 21:51:57'),
(26, 31, 35.00, '/uploads/1769905036_697e9b8ceb57b.jpg', 'APROBADO', '2026-02-01 00:17:20'),
(27, 32, 35.00, '/uploads/1770040387_6980ac430db88.jpeg', 'PENDIENTE', '2026-02-02 13:53:08'),
(28, 33, 35.00, '/uploads/1770081849_69814e392df03.jpg', 'PENDIENTE', '2026-02-03 01:24:09'),
(29, 34, 35.00, '/uploads/1770224054_698379b606a85.jpg', 'PENDIENTE', '2026-02-04 16:54:14'),
(30, 35, 35.00, '/uploads/1770235505_6983a67132540.jpg', 'PENDIENTE', '2026-02-04 20:05:05'),
(31, 36, 35.00, '/uploads/1770243699_6983c6732b08a.jpg', 'PENDIENTE', '2026-02-04 22:21:39'),
(32, 37, 35.00, '/uploads/1770252978_6983eab26bc64.jpg', 'PENDIENTE', '2026-02-05 00:56:18'),
(33, 38, 35.00, '/uploads/1770311500_6984cf4c65f9c.jpeg', 'PENDIENTE', '2026-02-05 17:11:40'),
(34, 39, 35.00, '/uploads/1770312072_6984d18849a4a.png', 'PENDIENTE', '2026-02-05 17:21:12'),
(35, 40, 35.00, '/uploads/1770326872_69850b58dea1a.png', 'PENDIENTE', '2026-02-05 21:27:54'),
(36, 41, 35.00, '/uploads/1770330919_69851b27d88b8.jpg', 'PENDIENTE', '2026-02-05 22:35:19'),
(37, 42, 35.00, '/uploads/1770390465_698603c10fa0a.jpg', 'PENDIENTE', '2026-02-06 15:07:45'),
(38, 43, 35.00, '/uploads/1770413622_69865e361ec4a.jpg', 'PENDIENTE', '2026-02-06 21:33:42'),
(39, 44, 35.00, '/uploads/1770413918_69865f5e0128f.jpg', 'PENDIENTE', '2026-02-06 21:38:38'),
(40, 45, 35.00, '/uploads/1770600195_698937039c4f6.jpg', 'PENDIENTE', '2026-02-09 01:23:15'),
(41, 46, 35.00, '/uploads/1770644705_6989e4e1861cd.png', 'PENDIENTE', '2026-02-09 13:45:06'),
(42, 47, 35.00, '/uploads/1770730408_698b33a8d1dde.jpg', 'PENDIENTE', '2026-02-10 13:33:28'),
(43, 48, 35.00, '/uploads/1770730635_698b348b31e80.jpg', 'PENDIENTE', '2026-02-10 13:37:15'),
(44, 49, 35.00, '/uploads/1770733041_698b3df12d48a.jpg', 'PENDIENTE', '2026-02-10 14:17:21'),
(45, 50, 35.00, '/uploads/1770733592_698b4018144ca.jpeg', 'PENDIENTE', '2026-02-10 14:26:32'),
(46, 51, 35.00, '/uploads/1770734315_698b42ebd7d6e.jpg', 'APROBADO', '2026-02-10 14:38:35'),
(47, 52, 35.00, '/uploads/1770763564_698bb52c6069c.jpg', 'PENDIENTE', '2026-02-10 22:46:04'),
(48, 53, 35.00, '/uploads/1770772597_698bd8757c3a4.jpg', 'PENDIENTE', '2026-02-11 01:16:37'),
(49, 54, 35.00, '/uploads/1770905388_698ddf2cb23a8.jpeg', 'PENDIENTE', '2026-02-12 14:09:48'),
(50, 55, 35.00, '/uploads/1770919847_698e17a7cd20b.jpeg', 'PENDIENTE', '2026-02-12 18:10:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_admin`
--

CREATE TABLE `usuarios_admin` (
  `id` int UNSIGNED NOT NULL,
  `usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('ADMIN','REVISOR') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REVISOR',
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_admin`
--

INSERT INTO `usuarios_admin` (`id`, `usuario`, `password`, `rol`, `nombre`) VALUES
(1, 'AgroVet-2026', '$2y$10$Wv5vuJou0cvswjd7djdQJuvtWn1G.3pVKS46d2qz1O9eHQYEXuCI2', 'ADMIN', 'Superarse Administrador');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `participantes`
--
ALTER TABLE `participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participante_id` (`participante_id`);

--
-- Indices de la tabla `usuarios_admin`
--
ALTER TABLE `usuarios_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `participantes`
--
ALTER TABLE `participantes`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `usuarios_admin`
--
ALTER TABLE `usuarios_admin`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `transacciones`
--
ALTER TABLE `transacciones`
  ADD CONSTRAINT `transacciones_ibfk_1` FOREIGN KEY (`participante_id`) REFERENCES `participantes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
