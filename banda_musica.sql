-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-12-2025 a las 16:35:07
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
-- Base de datos: `banda_musica`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actuaciones`
--

CREATE TABLE `actuaciones` (
  `id_actuacion` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `lugar` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia`
--

CREATE TABLE `asistencia` (
  `id_asistencia` int(11) NOT NULL,
  `id_musico` int(11) NOT NULL,
  `id_actuacion` int(11) NOT NULL,
  `confirmacion` enum('si','no','pendiente') DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `musicos`
--

CREATE TABLE `musicos` (
  `id_musico` int(11) NOT NULL COMMENT 'identificador único del músico ',
  `nombre` varchar(150) NOT NULL COMMENT 'nombre del músico ',
  `apellidos` varchar(150) NOT NULL COMMENT 'apellidos del músico',
  `instrumento` varchar(100) NOT NULL COMMENT 'instrumento que toca',
  `telefono` varchar(30) NOT NULL COMMENT 'teléfono de contacto ',
  `email` varchar(150) NOT NULL COMMENT 'correo electrónico ',
  `fecha_alta` date NOT NULL COMMENT 'fecha de incorporación'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `musicos`
--

INSERT INTO `musicos` (`id_musico`, `nombre`, `apellidos`, `instrumento`, `telefono`, `email`, `fecha_alta`) VALUES
(2, 'Lorena ', 'Herranz Pascual', 'Fliscorno', '600123456', 'lorena@email.com', '1998-11-21'),
(3, 'Isabel ', 'Herranz Barbero', 'Clarinete', '611998877', 'isabel@email.com', '1996-11-23'),
(7, 'Sandra', 'Ríos Peces', 'Triángulo', '682729922', 'sandra@gmail.com', '2025-11-28'),
(9, 'Sergio', 'Hernández Pineda', 'Clarinete', '656565556', 'sergio@gmail.com', '2024-09-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa_actuacion`
--

CREATE TABLE `programa_actuacion` (
  `id_programa` int(11) NOT NULL,
  `id_actuacion` int(11) NOT NULL,
  `id_obra` int(11) NOT NULL,
  `orden` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `repertorio`
--

CREATE TABLE `repertorio` (
  `id_obra` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `compositor` varchar(150) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'ensayando',
  `enlace_partitura` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(20) DEFAULT 'musico'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actuaciones`
--
ALTER TABLE `actuaciones`
  ADD PRIMARY KEY (`id_actuacion`);

--
-- Indices de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD UNIQUE KEY `uk_musico_actuacion` (`id_musico`,`id_actuacion`),
  ADD KEY `id_actuacion` (`id_actuacion`);

--
-- Indices de la tabla `musicos`
--
ALTER TABLE `musicos`
  ADD PRIMARY KEY (`id_musico`);

--
-- Indices de la tabla `programa_actuacion`
--
ALTER TABLE `programa_actuacion`
  ADD PRIMARY KEY (`id_programa`),
  ADD KEY `id_actuacion` (`id_actuacion`),
  ADD KEY `id_obra` (`id_obra`);

--
-- Indices de la tabla `repertorio`
--
ALTER TABLE `repertorio`
  ADD PRIMARY KEY (`id_obra`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actuaciones`
--
ALTER TABLE `actuaciones`
  MODIFY `id_actuacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  MODIFY `id_asistencia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `musicos`
--
ALTER TABLE `musicos`
  MODIFY `id_musico` int(11) NOT NULL AUTO_INCREMENT COMMENT 'identificador único del músico ', AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `programa_actuacion`
--
ALTER TABLE `programa_actuacion`
  MODIFY `id_programa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `repertorio`
--
ALTER TABLE `repertorio`
  MODIFY `id_obra` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencia`
--
ALTER TABLE `asistencia`
  ADD CONSTRAINT `asistencia_ibfk_1` FOREIGN KEY (`id_musico`) REFERENCES `musicos` (`id_musico`) ON DELETE CASCADE,
  ADD CONSTRAINT `asistencia_ibfk_2` FOREIGN KEY (`id_actuacion`) REFERENCES `actuaciones` (`id_actuacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `programa_actuacion`
--
ALTER TABLE `programa_actuacion`
  ADD CONSTRAINT `programa_actuacion_ibfk_1` FOREIGN KEY (`id_actuacion`) REFERENCES `actuaciones` (`id_actuacion`) ON DELETE CASCADE,
  ADD CONSTRAINT `programa_actuacion_ibfk_2` FOREIGN KEY (`id_obra`) REFERENCES `repertorio` (`id_obra`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
