DROP DATABASE IF EXISTS `inventario`;
CREATE DATABASE `inventario` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


USE `inventario`;

-- Tabla usuario
CREATE TABLE `usuario`(
    `idUsuario` INT AUTO_INCREMENT NOT NULL,
    `nombreUsuario` VARCHAR(100) NOT NULL UNIQUE,
    `correoUsuario` VARCHAR(250) NOT NULL UNIQUE,
    `contrasenaUsuario` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`idUsuario`)
);

-- Tabla categoria
CREATE TABLE `categoria`(
    `idCategoria` INT AUTO_INCREMENT NOT NULL,
    `nombreCategoria` VARCHAR(200) NOT NULL UNIQUE,
    `estadoCategoria` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`idCategoria`)
);

-- Tabla proveedor
CREATE TABLE `proveedor`(
    `idProveedor` INT AUTO_INCREMENT NOT NULL,
    `nombreProveedor` VARCHAR(150) NOT NULL,
    `telefonoProveedor` VARCHAR(20) NOT NULL,
    `correoProveedor` VARCHAR(250) NOT NULL UNIQUE,
    `direccionProveedor` VARCHAR(255) NOT NULL,
    `estadoProveedor` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`idProveedor`)
);

-- Tabla producto
CREATE TABLE `producto`(
    `idProducto` INT AUTO_INCREMENT NOT NULL,
    `idCategoria` INT NOT NULL,
    `nombreProducto` VARCHAR(150) NOT NULL,
    `descripcionProducto` TEXT DEFAULT NULL,
    `stockActual` INT NOT NULL DEFAULT 0,
    `estadoProducto` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`idProducto`),
    FOREIGN KEY (`idCategoria`) REFERENCES `categoria`(`idCategoria`)
);

-- Tabla productoProveedor
CREATE TABLE `productoProveedor`(
    `idProductoProveedor` INT AUTO_INCREMENT NOT NULL,
    `idProducto` INT NOT NULL,
    `idProveedor` INT NOT NULL,
    `precioCompra` DECIMAL(10,2) NOT NULL,
    `estadoProductoProveedor` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`idProductoProveedor`),
    FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`),
    FOREIGN KEY (`idProveedor`) REFERENCES `proveedor` (`idProveedor`)
);

-- Tabla kardex
CREATE TABLE `kardex`(
    `idKardex` INT AUTO_INCREMENT NOT NULL,
    `idProductoProveedor` INT NOT NULL,
    `tipoMovimiento` ENUM('ENTRADA','SALIDA') NOT NULL,
    `cantidad` INT NOT NULL,
    `ValorTotal` DECIMAL(10,2) NOT NULL,
    `fechaMovimiento` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `observacion` TEXT DEFAULT NULL,
    `estadoKardex` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`idKardex`),
    FOREIGN KEY (`idProductoProveedor`) REFERENCES `productoProveedor` (`idProductoProveedor`)
);