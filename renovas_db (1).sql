-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 07:10:44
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
-- Base de datos: `renovas_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria_rcd`
--

CREATE TABLE `categoria_rcd` (
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'activa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria_rcd`
--

INSERT INTO `categoria_rcd` (`categoria_id`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Madera', 'Materiales de madera recuperados', 'activa'),
(2, 'Cerámica', 'Cerámicas y revestimientos', 'activa'),
(3, 'Metales', 'Materiales metálicos recuperados', 'activa'),
(4, 'Pintura', 'Pintura sobrante aprovechable', 'activa'),
(5, 'Otros', 'Otros materiales RCD', 'activa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gestor_sitio`
--

CREATE TABLE `gestor_sitio` (
  `gestor_sitio_id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `tipo` varchar(80) DEFAULT NULL,
  `ubicacion_id` int(11) DEFAULT NULL,
  `fuente_verificada` tinyint(1) DEFAULT 0,
  `contacto` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `material_rcd`
--

CREATE TABLE `material_rcd` (
  `material_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `ubicacion_id` int(11) DEFAULT NULL,
  `tipo_material` varchar(100) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `unidad` varchar(30) NOT NULL,
  `estado_material` varchar(50) NOT NULL,
  `caracteristicas` text DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicacion`
--

CREATE TABLE `publicacion` (
  `publicacion_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `modalidad` varchar(30) NOT NULL,
  `disponibilidad` varchar(30) DEFAULT 'Disponible',
  `titulo` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `publicada_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `rol_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`rol_id`, `nombre`, `descripcion`) VALUES
(1, 'Administrador', 'Gestiona la plataforma'),
(2, 'Usuario', 'Publica y consulta materiales');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento_rcd`
--

CREATE TABLE `seguimiento_rcd` (
  `seguimiento_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `estado_anterior` varchar(50) DEFAULT NULL,
  `estado_nuevo` varchar(50) DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `registrado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud`
--

CREATE TABLE `solicitud` (
  `solicitud_id` int(11) NOT NULL,
  `publicacion_id` int(11) NOT NULL,
  `solicitante_id` int(11) NOT NULL,
  `modalidad` varchar(30) DEFAULT NULL,
  `estado` varchar(30) DEFAULT 'Pendiente',
  `mensaje` text DEFAULT NULL,
  `creada_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicacion`
--

CREATE TABLE `ubicacion` (
  `ubicacion_id` int(11) NOT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `localidad` varchar(100) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `referencia` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int(11) NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `estado` varchar(20) DEFAULT 'activo',
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `rol_id`, `nombre`, `correo`, `telefono`, `contrasena_hash`, `estado`, `creado_en`) VALUES
(1, 2, 'Lizeth Daniela Quintero Olaya', 'liz123@gmail.com', '3246609166', '$2y$10$IV8VFL/8za8/3YaPLTYSleeqPtWkbnDEjzca3fR/mpkqAOi/wlBYe', 'activo', '2026-12-01 00:25:36');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria_rcd`
--
ALTER TABLE `categoria_rcd`
  ADD PRIMARY KEY (`categoria_id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `gestor_sitio`
--
ALTER TABLE `gestor_sitio`
  ADD PRIMARY KEY (`gestor_sitio_id`),
  ADD KEY `ubicacion_id` (`ubicacion_id`);

--
-- Indices de la tabla `material_rcd`
--
ALTER TABLE `material_rcd`
  ADD PRIMARY KEY (`material_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `ubicacion_id` (`ubicacion_id`);

--
-- Indices de la tabla `publicacion`
--
ALTER TABLE `publicacion`
  ADD PRIMARY KEY (`publicacion_id`),
  ADD KEY `material_id` (`material_id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`rol_id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `seguimiento_rcd`
--
ALTER TABLE `seguimiento_rcd`
  ADD PRIMARY KEY (`seguimiento_id`),
  ADD KEY `material_id` (`material_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  ADD PRIMARY KEY (`solicitud_id`),
  ADD KEY `publicacion_id` (`publicacion_id`),
  ADD KEY `solicitante_id` (`solicitante_id`);

--
-- Indices de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  ADD PRIMARY KEY (`ubicacion_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categoria_rcd`
--
ALTER TABLE `categoria_rcd`
  MODIFY `categoria_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `gestor_sitio`
--
ALTER TABLE `gestor_sitio`
  MODIFY `gestor_sitio_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `material_rcd`
--
ALTER TABLE `material_rcd`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `publicacion`
--
ALTER TABLE `publicacion`
  MODIFY `publicacion_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `rol_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `seguimiento_rcd`
--
ALTER TABLE `seguimiento_rcd`
  MODIFY `seguimiento_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  MODIFY `solicitud_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  MODIFY `ubicacion_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `gestor_sitio`
--
ALTER TABLE `gestor_sitio`
  ADD CONSTRAINT `gestor_sitio_ibfk_1` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicacion` (`ubicacion_id`);

--
-- Filtros para la tabla `material_rcd`
--
ALTER TABLE `material_rcd`
  ADD CONSTRAINT `material_rcd_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  ADD CONSTRAINT `material_rcd_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categoria_rcd` (`categoria_id`),
  ADD CONSTRAINT `material_rcd_ibfk_3` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicacion` (`ubicacion_id`);

--
-- Filtros para la tabla `publicacion`
--
ALTER TABLE `publicacion`
  ADD CONSTRAINT `publicacion_ibfk_1` FOREIGN KEY (`material_id`) REFERENCES `material_rcd` (`material_id`);

--
-- Filtros para la tabla `seguimiento_rcd`
--
ALTER TABLE `seguimiento_rcd`
  ADD CONSTRAINT `seguimiento_rcd_ibfk_1` FOREIGN KEY (`material_id`) REFERENCES `material_rcd` (`material_id`),
  ADD CONSTRAINT `seguimiento_rcd_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `solicitud`
--
ALTER TABLE `solicitud`
  ADD CONSTRAINT `solicitud_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicacion` (`publicacion_id`),
  ADD CONSTRAINT `solicitud_ibfk_2` FOREIGN KEY (`solicitante_id`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `rol` (`rol_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
