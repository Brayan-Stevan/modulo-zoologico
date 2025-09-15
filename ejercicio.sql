-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-09-2025 a las 00:12:17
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
-- Base de datos: `ejercicio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_bo`
--

CREATE TABLE `tipo_bo` (
  `id_tipo_boleta` int(11) NOT NULL,
  `tipo_boleta` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_bo`
--

INSERT INTO `tipo_bo` (`id_tipo_boleta`, `tipo_boleta`) VALUES
(1, 'Adulto'),
(2, 'Estudiante'),
(3, 'Niño');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tip_user`
--

CREATE TABLE `tip_user` (
  `id_tipo_user` int(11) NOT NULL,
  `tipo_user` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tip_user`
--

INSERT INTO `tip_user` (`id_tipo_user`, `tipo_user`) VALUES
(1, 'admin'),
(2, 'aprendiz'),
(3, 'funcionario'),
(6, 'PROFESOR'),
(7, 'DIRECTOR');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `documento` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `correo` varchar(70) NOT NULL,
  `contrasena` varchar(500) NOT NULL,
  `user` varchar(40) NOT NULL,
  `id_tipo_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`documento`, `nombre`, `correo`, `contrasena`, `user`, `id_tipo_user`) VALUES
(11909090, 'pepito perezz', '', '$2y$10$vGCJmUMXhPTX1g6tD2dH9uHQbeXT.1pcGZcHFomH.E8dKj6Tg8XA6', 'pepitogo', 2),
(123344565, 'santiago', '', '1234567', 'santi', 2),
(1005343433, 'Petro', 'petrosky123@gmail.com', '$2y$10$SamgqS52VKbWFtknApe46.vTxF0e.N968IR6MbG5kIZWmySjZNSs.', 'Petrosky', 2),
(1005411567, 'Basto', 'sombrahdepaz@gmail.com', '$2y$10$hpNbp0O3/kGiqo08xPf8qOZLpKRJAidYddOwnKmbHSjtO0vwag1oC', 'Sombra', 3),
(1006511658, 'stevan', 'bastobrayan246@gmail.com', '$2y$10$6wPu8R2f1wELfKT/dGfeEevtKJUxBQXXplY890JTPMCalVfvMpGim', 'brayan', 1),
(1006522777, 'duvan', '', '$2y$10$11/Y//JU2qLLXlgDRNG9/uQRzF.A1KnbBN5PTCqCgBNtqAiEwHyrW', 'duvancho', 2),
(1105461467, 'sebastian garcia', '', '$2y$10$Rvo1MQdQIpnLLe2qVdP.OuulMMjkmBTwyRwdCov5p0LVGBfr2oFrW', 'sebas121', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visita`
--

CREATE TABLE `visita` (
  `id_visita` int(11) NOT NULL,
  `documento_visita` int(12) NOT NULL,
  `nombre_visita` text NOT NULL,
  `sexo` enum('Masculino','Femenino','','') NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `fecha_visita` datetime NOT NULL,
  `id_tipo_boleta` int(11) NOT NULL,
  `doc_func` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `visita`
--

INSERT INTO `visita` (`id_visita`, `documento_visita`, `nombre_visita`, `sexo`, `telefono`, `fecha_visita`, `id_tipo_boleta`, `doc_func`) VALUES
(5, 1006453453, 'Juan Perez', 'Masculino', '3212423423', '2025-09-14 19:18:16', 1, 1005411567),
(6, 1002334533, 'JOSE LUIS', 'Masculino', '3224232434', '2025-09-15 18:00:00', 1, 1005411567),
(7, 1003245344, 'DIDIER REYES', 'Masculino', '3214356776', '2025-10-14 15:00:00', 1, 1005411567),
(8, 1002334533, 'Juan Perez', 'Masculino', '3212423423', '2025-09-15 16:03:07', 1, 1005411567);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tipo_bo`
--
ALTER TABLE `tipo_bo`
  ADD PRIMARY KEY (`id_tipo_boleta`);

--
-- Indices de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  ADD PRIMARY KEY (`id_tipo_user`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`documento`),
  ADD KEY `id_tp_user` (`id_tipo_user`);

--
-- Indices de la tabla `visita`
--
ALTER TABLE `visita`
  ADD PRIMARY KEY (`id_visita`),
  ADD KEY `id_tipo_boleta` (`id_tipo_boleta`),
  ADD KEY `fk_visita_docfunc` (`doc_func`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tipo_bo`
--
ALTER TABLE `tipo_bo`
  MODIFY `id_tipo_boleta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  MODIFY `id_tipo_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `visita`
--
ALTER TABLE `visita`
  MODIFY `id_visita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_tipo_user`) REFERENCES `tip_user` (`id_tipo_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `visita`
--
ALTER TABLE `visita`
  ADD CONSTRAINT `fk_visita_docfunc` FOREIGN KEY (`doc_func`) REFERENCES `user` (`documento`) ON UPDATE CASCADE,
  ADD CONSTRAINT `visita_ibfk_2` FOREIGN KEY (`id_tipo_boleta`) REFERENCES `tipo_bo` (`id_tipo_boleta`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
