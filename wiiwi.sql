-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-10-2022 a las 22:48:12
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `wiiwi`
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
(1, 'Linea de Computadores'),
(2, 'Linea de Impresoras'),
(3, 'Linea de Plotter'),
(4, 'Linea de Accesorios / Personal'),
(5, 'Linea UPS');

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
  `email` text DEFAULT NULL COMMENT 'Correo electrónico del cliente',
  `fecha_nacimiento` date DEFAULT NULL COMMENT 'Campo opcional, donde se le solicitara la fecha de nacimiento del cliente para enviarles alguna tarjeta de felicitaciones o articulo por ser cliente preferencial.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`tipo_documento`, `id_cliente`, `nombres`, `apellidos`, `direccion`, `celular`, `email`, `fecha_nacimiento`) VALUES
('Cedula', 2667600, 'Carolina', 'Lopez Pineda', 'Calle 6 No. 20 - 40 Pereira', 311000000, 'carmenelena@gmail.com', '1989-08-11'),
('Pasaporte', 3433223, 'Pedro', 'Rios', 'Cra 5 No. 14-16 Centro Pereira', 311000450, 'pedro123@gmail.com', '1970-05-18');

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
(1, '2020-08-26', 2667600),
(2, '2020-08-25', 3433223);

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
(1, 'Computador HP – 14-DQ1004Ia Core i5 – 1035G1', 1850000, 1, 123456),
(2, 'Plotter – Epson Sure Color F571 de Sublimacion - 24', 2300000, 1, 123456),
(3, 'UPS Forza NT – 751 UPS 750VA', 500000, 5, 123456),
(4, 'Accesorios Genericos, Pantalla Mustang de Pared', 450000, 4, 123456);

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
  `email` text DEFAULT NULL COMMENT 'Email del Proveedor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`tipo_documento`, `id_proveedor`, `nombres`, `apellidos`, `direccion`, `celular`, `email`) VALUES
('NIT', 123456, 'Federico', 'Salazar Botero', 'Empresa COMPUTO INTERNACIONAL', 311000005, 'ComputoInternacional@gmail.com');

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
(1, 1, 1, 2),
(2, 1, 2, 1);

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
  MODIFY `id_categoria` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Codigo de la categoría (numero), Auto Incremento A.I./', AUTO_INCREMENT=62993;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `id_factura` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Codigo de la Factura (Consecutivo / Auto Incremento A.I./', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Código del Producto / Auto Incremento A.I./', AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'Id_Venta, Auto Incremento A.I./', AUTO_INCREMENT=5;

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
