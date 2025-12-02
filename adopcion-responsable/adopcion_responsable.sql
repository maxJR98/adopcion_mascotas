-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2025 a las 03:06:38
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
-- Base de datos: `adopcion_responsable`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `adopciones`
--

CREATE TABLE `adopciones` (
  `id_adopcion` int(11) NOT NULL,
  `id_mascota` int(11) DEFAULT NULL,
  `id_adoptante` int(11) DEFAULT NULL,
  `fecha_adopcion` datetime DEFAULT current_timestamp(),
  `compromiso_esterilizacion` tinyint(1) DEFAULT 0,
  `compromiso_vacunacion` tinyint(1) DEFAULT 0,
  `compromiso_cuidado` tinyint(1) DEFAULT 0,
  `motivo_adopcion` text DEFAULT NULL,
  `estado` enum('activa','finalizada','cancelada') DEFAULT 'activa',
  `documento_pdf` varchar(255) DEFAULT NULL,
  `fecha_compromiso` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `adopciones`
--

INSERT INTO `adopciones` (`id_adopcion`, `id_mascota`, `id_adoptante`, `fecha_adopcion`, `compromiso_esterilizacion`, `compromiso_vacunacion`, `compromiso_cuidado`, `motivo_adopcion`, `estado`, `documento_pdf`, `fecha_compromiso`) VALUES
(1, 4, 1, '2025-11-30 19:36:03', 1, 1, 1, 'me encantan los gatos ', 'activa', NULL, NULL),
(2, 1, 1, '2025-11-30 22:07:23', 1, 1, 1, '------------', 'activa', NULL, NULL),
(3, 7, 1, '2025-11-30 22:18:55', 1, 1, 1, '------', 'activa', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contenido_informativo`
--

CREATE TABLE `contenido_informativo` (
  `id_contenido` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `contenido` text NOT NULL,
  `tipo` enum('curiosidad','consejo','noticia') DEFAULT 'consejo',
  `imagen` varchar(255) DEFAULT NULL,
  `id_usuario_publicador` int(11) DEFAULT NULL,
  `fecha_publicacion` datetime DEFAULT current_timestamp(),
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id_mascota` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` enum('perro','gato','otro') NOT NULL,
  `especie` varchar(50) DEFAULT NULL,
  `sexo` enum('macho','hembra') NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `esterilizado` tinyint(1) DEFAULT 0,
  `vacunado` tinyint(1) DEFAULT 0,
  `descripcion` text DEFAULT NULL,
  `foto_principal` varchar(255) DEFAULT 'default-pet.jpg',
  `estado` enum('disponible','adoptado','en_proceso') DEFAULT 'disponible',
  `id_usuario_publicador` int(11) DEFAULT NULL,
  `fecha_publicacion` datetime DEFAULT current_timestamp(),
  `fecha_nacimiento` date DEFAULT NULL,
  `tamanio` enum('pequeno','mediano','grande') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id_mascota`, `nombre`, `tipo`, `especie`, `sexo`, `edad`, `esterilizado`, `vacunado`, `descripcion`, `foto_principal`, `estado`, `id_usuario_publicador`, `fecha_publicacion`, `fecha_nacimiento`, `tamanio`) VALUES
(1, 'Max', 'perro', NULL, 'macho', 2, 1, 1, 'Perro juguetón y cariñoso, le encanta correr en el parque', NULL, 'en_proceso', NULL, '2025-11-30 14:07:04', NULL, NULL),
(2, 'Luna', 'gato', NULL, 'hembra', 1, 0, 1, 'Gatita tranquila, ideal para apartamento', NULL, 'disponible', NULL, '2025-11-30 14:07:04', NULL, NULL),
(3, 'Rocky', 'perro', NULL, 'macho', 3, 1, 0, 'Perro guardián y fiel, necesita espacio para ejercitarse', NULL, 'disponible', NULL, '2025-11-30 14:07:04', NULL, NULL),
(4, 'Manchas', 'gato', NULL, 'hembra', 1, 1, 1, 'Es una gata tranquila muy cariñosa', NULL, 'en_proceso', 1, '2025-11-30 19:35:18', NULL, NULL),
(5, 'dON rAMON', 'perro', NULL, 'macho', 1, 0, 1, 'DON RAMON solo tiene 4 meses de edad', 'default-pet.jpg', 'disponible', 1, '2025-11-30 21:10:09', NULL, NULL),
(6, 'Rex', 'perro', NULL, 'macho', 0, 0, 1, 'tiene 6 meses es un cachorro muy jugueton', 'default-pet.jpg', 'disponible', 1, '2025-11-30 21:11:26', NULL, NULL),
(7, 'PANCHO', 'otro', NULL, 'macho', 0, 0, 0, 'TIEN 1 MES', 'default-pet.jpg', 'en_proceso', 1, '2025-11-30 21:43:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento`
--

CREATE TABLE `seguimiento` (
  `id_seguimiento` int(11) NOT NULL,
  `id_adopcion` int(11) DEFAULT NULL,
  `fecha_seguimiento` datetime DEFAULT current_timestamp(),
  `foto_actualizada` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado_salud` enum('excelente','bueno','regular','malo') DEFAULT 'bueno',
  `tipo_seguimiento` enum('semanal','mensual','final') DEFAULT 'semanal',
  `aprobado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `seguimiento`
--

INSERT INTO `seguimiento` (`id_seguimiento`, `id_adopcion`, `fecha_seguimiento`, `foto_actualizada`, `observaciones`, `estado_salud`, `tipo_seguimiento`, `aprobado`) VALUES
(1, 1, '2025-11-30 19:36:35', NULL, '', 'excelente', 'semanal', 0),
(2, 3, '2025-11-30 22:19:17', NULL, '-------------', 'excelente', 'mensual', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `tipo` enum('admin','usuario') DEFAULT 'usuario',
  `estado` enum('activo','bloqueado') DEFAULT 'activo',
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `password`, `telefono`, `direccion`, `tipo`, `estado`, `fecha_registro`, `foto_perfil`) VALUES
(1, 'Administrador', 'admin@adopcion.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'admin', 'activo', '2025-11-30 14:07:04', NULL),
(2, 'juan carlos', 'juan@gmail.com', '$2y$10$U7dqusMPoOnhlhO8lkyyoucNyvKc.jp0.3fB19Ewz4j4vVILMRvxK', '123456', 'zona villa Adela ', 'usuario', 'activo', '2025-11-30 15:55:23', NULL),
(4, 'luna', 'luna@gmail.com', '$2y$10$/jqXHrqVDeKYJ3FqyN2OpOJ6xcQ/Wkf1uRtOS68uXHYB1v6O/qbFm', '7300678', 'av 6 de marzo', 'usuario', 'activo', '2025-11-30 18:48:51', NULL),
(5, 'daniel lopez', 'dani@gmail.com', '$2y$10$IbPMaoNNTDuQP4ukwE6jjuOQPHj.5bSeg2N4ZXbXgKCtRE9ZuU386', '7300678', 'el alto', 'usuario', 'activo', '2025-11-30 20:52:55', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitas_seguimiento`
--

CREATE TABLE `visitas_seguimiento` (
  `id_visita` int(11) NOT NULL,
  `id_adopcion` int(11) DEFAULT NULL,
  `fecha_visita` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado_visita` enum('pendiente','realizada','cancelada') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD PRIMARY KEY (`id_adopcion`),
  ADD KEY `id_mascota` (`id_mascota`),
  ADD KEY `id_adoptante` (`id_adoptante`);

--
-- Indices de la tabla `contenido_informativo`
--
ALTER TABLE `contenido_informativo`
  ADD PRIMARY KEY (`id_contenido`),
  ADD KEY `id_usuario_publicador` (`id_usuario_publicador`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id_mascota`),
  ADD KEY `id_usuario_publicador` (`id_usuario_publicador`);

--
-- Indices de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  ADD PRIMARY KEY (`id_seguimiento`),
  ADD KEY `id_adopcion` (`id_adopcion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `visitas_seguimiento`
--
ALTER TABLE `visitas_seguimiento`
  ADD PRIMARY KEY (`id_visita`),
  ADD KEY `id_adopcion` (`id_adopcion`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `adopciones`
--
ALTER TABLE `adopciones`
  MODIFY `id_adopcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `contenido_informativo`
--
ALTER TABLE `contenido_informativo`
  MODIFY `id_contenido` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id_mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  MODIFY `id_seguimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `visitas_seguimiento`
--
ALTER TABLE `visitas_seguimiento`
  MODIFY `id_visita` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `adopciones`
--
ALTER TABLE `adopciones`
  ADD CONSTRAINT `adopciones_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`),
  ADD CONSTRAINT `adopciones_ibfk_2` FOREIGN KEY (`id_adoptante`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `contenido_informativo`
--
ALTER TABLE `contenido_informativo`
  ADD CONSTRAINT `contenido_informativo_ibfk_1` FOREIGN KEY (`id_usuario_publicador`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `mascotas_ibfk_1` FOREIGN KEY (`id_usuario_publicador`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  ADD CONSTRAINT `seguimiento_ibfk_1` FOREIGN KEY (`id_adopcion`) REFERENCES `adopciones` (`id_adopcion`);

--
-- Filtros para la tabla `visitas_seguimiento`
--
ALTER TABLE `visitas_seguimiento`
  ADD CONSTRAINT `visitas_seguimiento_ibfk_1` FOREIGN KEY (`id_adopcion`) REFERENCES `adopciones` (`id_adopcion`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
