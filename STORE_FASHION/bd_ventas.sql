-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-09-2022 a las 03:30:31
-- Versión del servidor: 10.1.38-MariaDB
-- Versión de PHP: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_ventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` bigint(20) NOT NULL COMMENT 'Codigo de la categoría (numero), Auto Incremento A.I./',
  `descripcion_categoria` text NOT NULL COMMENT 'Nombre de la categoria ( Hardware)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `descripcion_categoria`) VALUES
(1, ' chaquetas '),
(2, 'Sacos'),
(4, 'Camisa polo'),
(5, 'Camisa tela fria'),
(6, 'pantalon jogger'),
(7, 'pantalon chalomy'),
(8, 'blusas mujer'),
(9, 'pantalon mujer  div'),
(10, 'gorras'),
(11, 'Conjunto Deportivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `tipo_documento` text NOT NULL COMMENT 'Tipo de documento, como Cedula, NIT, Pasaporte, Cedula extranjería',
  `id_cliente` bigint(20) NOT NULL COMMENT 'Numero de identificacion del Cliente, ya sea el numero de la cedula, pasaportes, etc',
  `nombres` text NOT NULL COMMENT 'Nombre completo del cliente',
  `apellidos` text NOT NULL COMMENT 'Apellido completo del cliente',
  `direccion` text NOT NULL COMMENT 'Dirección del cliente',
  `celular` bigint(20) NOT NULL COMMENT 'Numero telefónico del cliente',
  `email` text COMMENT 'Correo electrónico del cliente',
  `fecha_nacimiento` date DEFAULT NULL COMMENT 'Campo opcional, donde se le solicitara la fecha de nacimiento del cliente para enviarles alguna tarjeta de felicitaciones o articulo por ser cliente preferencial.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`tipo_documento`, `id_cliente`, `nombres`, `apellidos`, `direccion`, `celular`, `email`, `fecha_nacimiento`) VALUES
('cedula ciudadania', 24580609, 'lucena', 'ramos', 'quintas del cacique ML#5', 3164166762, 'ramos345@gmail.com', '1990-05-04'),
('cedula ciudadania', 1091202634, 'dani ', 'perez', 'balcones viejo mz8 casa34', 3046800227, 'daniela.123@gamil.com', '2005-07-02'),
('cedula ciudadania', 1091202692, 'daniela', 'ocampo sepulveda', 'balcones mz8 casa36', 3046800220, 'daniela.123@gamil.com', '1996-08-25'),
('tarjeta de identidad', 1092456013, 'sofia', 'valderrama', 'cra23#32-35', 3113107084, 'sofiavalderrama0501@gmail.com', '2006-01-05'),
('tarjeta de identidad', 1097390897, 'angely', 'herrera', 'llanitos guarala MZ41#13', 3135753436, 'herreraangely@gmail.com', '2005-09-15'),
('tarjeta de identidad', 1097391137, 'nicol dahiana', 'rojas diaz', 'quintas del cacique MZL#12', 3107169276, 'nicolrojas@gmail.com', '2005-07-17'),
('cedula ciudadania', 1098336503, 'fabian', 'rojas  ramos', 'quintas del cacique MZL#12', 3208409876, 'fabianrojas.780@gmail.com', '1990-04-10'),
('cedula ciudadania', 1098336697, 'jessica alejandra', 'diaz bonilla', 'quintas del cacique MZL#12', 3122701390, 'bonilla500.@gmail.com', '1994-03-22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `id_factura` bigint(20) NOT NULL COMMENT 'Codigo de la Factura (Consecutivo / Auto Incremento A.I./',
  `fecha_factura` date NOT NULL COMMENT 'Fecha dd/mm/aaaa que se registro la venta de los productos (Hardware)',
  `id_cliente` bigint(20) NOT NULL COMMENT 'Id Cliente, quien compro los productos (Hardware)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`id_factura`, `fecha_factura`, `id_cliente`) VALUES
(145, '2022-08-11', 1097391137),
(229, '2022-08-11', 1097391137),
(234, '2022-08-11', 1097391137),
(326, '2022-08-11', 1097391137),
(367, '2022-08-11', 1097391137),
(432, '2022-08-11', 1097391137),
(1705, '2022-04-15', 1097391137),
(1721, '2022-04-15', 1097391137),
(2387, '2022-04-15', 1097391137),
(2568, '2022-04-15', 1097391137);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` bigint(20) NOT NULL COMMENT 'Código del Producto / Auto Incremento A.I./',
  `descripcion_producto` text NOT NULL COMMENT 'Descripcion detallada del producto',
  `precio` bigint(20) NOT NULL COMMENT '$$$ Precio del Producto (Hardware)',
  `id_categoria` bigint(20) NOT NULL COMMENT 'Categoria del Producto ( Hardware)',
  `Id_proveedor` bigint(20) NOT NULL COMMENT 'Id del Proveedor que suministra el Producto (Hardware)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `descripcion_producto`, `precio`, `id_categoria`, `Id_proveedor`) VALUES
(1, 'Camisa Polo', 55000, 4, 10943567823),
(2, 'camisa tela fria', 45000, 5, 10987654312),
(3, 'cortavientos', 67000, 2, 1090536789),
(4, 'jean mujer', 120000, 7, 10965432314),
(5, 'blusas', 35000, 9, 1095687432),
(6, 'conjuntos deportivos', 57000, 10, 24580970),
(7, 'bodys', 25000, 4, 24584868),
(8, 'pijamas', 30000, 9, 24568789);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `tipo_documento` text NOT NULL COMMENT 'Tipo de documento, como Cedula, NIT, Pasaporte, Cedula extranjería',
  `id_proveedor` bigint(20) NOT NULL COMMENT 'Numero de identificación del Proveedor, ya sea el numero de la cedula, pasaportes, etc',
  `nombres` text NOT NULL COMMENT 'Nombre completo del Proveedor',
  `apellidos` text NOT NULL COMMENT 'Apellido del Proveedor',
  `direccion` text NOT NULL COMMENT 'Direccion del Proveedor / Empresa',
  `celular` bigint(20) NOT NULL COMMENT 'Celular del Proveedor',
  `email` text COMMENT 'Email del Proveedor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`tipo_documento`, `id_proveedor`, `nombres`, `apellidos`, `direccion`, `celular`, `email`) VALUES
('cedula ciudadania', 24568789, 'johana', 'martinez', 'bogota', 3122708932, 'johana1454.@gmail.com'),
('cedula ciudadania', 24580970, 'Dian Chalomy', 'ramirez', 'pereira', 3218484096, 'dian12.@gmail.com'),
('cedula ciudadania', 24584868, 'claudia', 'patricia', 'balcones mz8 casa36', 3046800227, 'claudiasepulveda.123@gamil.com'),
('cedula ciudadania', 1090536789, 'yesenia', 'diaz', 'bogota', 3015036754, 'diazyesenia8790@gmail.com'),
('cedula cuidadania', 1095687432, 'daniela', 'beltran', 'pereira', 3245678906, 'beltran67.@gmail.com'),
('cedula ciudadania', 10943567823, 'juanda shop', 'perez', 'pereira', 3219210473, 'juandashop.@gmail.com'),
('cedula ciudadania', 10965432314, 'alejandra', 'mosquera', 'cali', 3254321567, 'mosquera23345.@gmail.com'),
('cedula ciudadania', 10967453215, 'pitonisa aleja', 'molina', 'cali', 3156789045, 'alejamolina.@gmail.com'),
('cedula ciudadania', 10987654312, 'play mod', 'diel', 'pereira', 314773413, 'diel.5467.@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` bigint(20) NOT NULL COMMENT 'Id_Venta, Auto Incremento A.I./',
  `id_factura` bigint(11) NOT NULL COMMENT 'Numero de la Factura ( código) ',
  `id_producto` bigint(11) NOT NULL COMMENT 'Codigo del Producto (Hardware)',
  `cantidad` int(11) NOT NULL COMMENT 'Cantidad del Producto ( Hardware)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_factura`, `id_producto`, `cantidad`) VALUES
(1, 145, 1, 4),
(2, 229, 2, 5),
(3, 234, 3, 2),
(4, 326, 4, 7),
(5, 367, 5, 9),
(6, 432, 6, 10),
(7, 1705, 7, 4),
(8, 1721, 8, 9);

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
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`id_factura`),
  ADD KEY `Id_Cliente` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `Id_Categoria` (`id_categoria`),
  ADD KEY `Id_Proveedor` (`Id_proveedor`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `Id_Factura` (`id_factura`),
  ADD KEY `Id_Producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Codigo de la categoría (numero), Auto Incremento A.I./', AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `id_factura` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Codigo de la Factura (Consecutivo / Auto Incremento A.I./', AUTO_INCREMENT=2569;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Código del Producto / Auto Incremento A.I./', AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Id_Venta, Auto Incremento A.I./', AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD CONSTRAINT `facturas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`Id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_factura`) REFERENCES `facturas` (`id_factura`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
