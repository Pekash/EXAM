-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-08-2025 a las 05:26:15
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
-- Base de datos: `biblioteca`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_DELETE_LIBRO` (IN `VLIB_ID` INT)   BEGIN
    DELETE FROM tbl_libros 
    WHERE lib_id = VLIB_ID;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_DELETE_USUARIO` (IN `VUSU_ID` INT)   DELETE FROM tbl_usuarios WHERE usu_id = VUSU_ID$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_INSERT_USUARIO` (IN `VUSU_NOMBRE` VARCHAR(50), IN `VUSU_CORREO` VARCHAR(50), IN `VUSU_PASS` VARCHAR(50), IN `VUSU_CEDULA` VARCHAR(15), IN `VUSU_ESTADO` VARCHAR(50))   INSERT INTO tbl_usuarios (usu_nombre, usu_correo, usu_pass, usu_cedula, usu_estado)
VALUES (VUSU_NOMBRE, VUSU_CORREO, VUSU_PASS, VUSU_CEDULA, VUSU_ESTADO)$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_SELECT_LIBRO` ()   SELECT * FROM tbl_libros$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_SELECT_USUARIO` ()   SELECT * FROM tbl_usuarios$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_detalle_prestamos`
--

CREATE TABLE `tbl_detalle_prestamos` (
  `det_id` int(11) NOT NULL,
  `pre_id` int(11) NOT NULL,
  `lib_id` int(11) NOT NULL,
  `det_cantidad` int(11) NOT NULL,
  `det_precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_libros`
--

CREATE TABLE `tbl_libros` (
  `lib_id` int(11) NOT NULL,
  `lib_nombre` varchar(50) NOT NULL,
  `lib_costo` varchar(50) NOT NULL,
  `lib_estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tbl_libros`
--

INSERT INTO `tbl_libros` (`lib_id`, `lib_nombre`, `lib_costo`, `lib_estado`) VALUES
(1, 'Cien Años de Soledad', '5.00$', 'Disponible'),
(2, 'El Principito', '3.50$', 'Disponible'),
(3, 'Juego de Tronos', '18.00', 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_prestamos`
--

CREATE TABLE `tbl_prestamos` (
  `pre_id` int(11) NOT NULL,
  `usu_id` int(11) NOT NULL,
  `pre_fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `pre_cantidad` decimal(10,2) NOT NULL,
  `pre_estado` enum('pendiente','devuelto','cancelado') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuarios`
--

CREATE TABLE `tbl_usuarios` (
  `usu_id` int(11) NOT NULL,
  `usu_nombre` varchar(50) NOT NULL,
  `usu_correo` varchar(50) NOT NULL,
  `usu_pass` varchar(50) NOT NULL,
  `usu_cedula` varchar(15) NOT NULL,
  `usu_estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tbl_usuarios`
--

INSERT INTO `tbl_usuarios` (`usu_id`, `usu_nombre`, `usu_correo`, `usu_pass`, `usu_cedula`, `usu_estado`) VALUES
(23, 'Pekash', 'pekas.adam@gmail.com', '1234', '1234567890', 'Activo'),
(24, 'Paloma', 'latte@gmail.com', '4321', '0987654321', 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tbl_detalle_prestamos`
--
ALTER TABLE `tbl_detalle_prestamos`
  ADD PRIMARY KEY (`det_id`),
  ADD KEY `fk_prestamo_detalle` (`pre_id`),
  ADD KEY `fk_libro_detalle` (`lib_id`);

--
-- Indices de la tabla `tbl_libros`
--
ALTER TABLE `tbl_libros`
  ADD PRIMARY KEY (`lib_id`);

--
-- Indices de la tabla `tbl_prestamos`
--
ALTER TABLE `tbl_prestamos`
  ADD PRIMARY KEY (`pre_id`),
  ADD KEY `fk_usuario_prestamo` (`usu_id`);

--
-- Indices de la tabla `tbl_usuarios`
--
ALTER TABLE `tbl_usuarios`
  ADD PRIMARY KEY (`usu_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tbl_detalle_prestamos`
--
ALTER TABLE `tbl_detalle_prestamos`
  MODIFY `det_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tbl_libros`
--
ALTER TABLE `tbl_libros`
  MODIFY `lib_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tbl_prestamos`
--
ALTER TABLE `tbl_prestamos`
  MODIFY `pre_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tbl_usuarios`
--
ALTER TABLE `tbl_usuarios`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbl_detalle_prestamos`
--
ALTER TABLE `tbl_detalle_prestamos`
  ADD CONSTRAINT `fk_libro_detalle` FOREIGN KEY (`lib_id`) REFERENCES `tbl_libros` (`lib_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_prestamo_detalle` FOREIGN KEY (`pre_id`) REFERENCES `tbl_prestamos` (`pre_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tbl_prestamos`
--
ALTER TABLE `tbl_prestamos`
  ADD CONSTRAINT `fk_usuario_prestamo` FOREIGN KEY (`usu_id`) REFERENCES `tbl_usuarios` (`usu_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
