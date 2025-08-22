DELIMITER $$
DROP FUNCTION IF EXISTS `insertarProductoProveedor`$$
CREATE FUNCTION `insertarProductoProveedor`(
    _idProducto INT,
    _idProveedor INT,
    _precioCompra DECIMAL(10,2),
    _estadoProductoProveedor TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existeRelacion INT;

    -- Verificar si ya existe la relacion entre producto y proveedor
    SELECT COUNT(*) INTO existeRelacion
    FROM productoProveedor
    WHERE idProducto = _idProducto
    AND idProveedor = _idProveedor;

    IF existeRelacion > 0 THEN
        RETURN FALSE;
    ELSE
        INSERT INTO productoProveedor(idProducto, idProveedor, precioCompra, estadoProductoProveedor)
        VALUES (_idProducto, _idProveedor, _precioCompra, _estadoProductoProveedor);

        RETURN TRUE;
    END IF;
END$$

DELIMITER $$
DROP FUNCTION IF EXISTS `actualizarProductoProveedor`$$
CREATE FUNCTION `actualizarProductoProveedor`(
    _idProductoProveedor INT,
    _idProducto INT,
    _idProveedor INT,
    _precioCompra DECIMAL(10,2),
    _estadoProductoProveedor TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existeRelacion INT;

    -- Validar que no exista otra relacion con el mismo producto y proveedor
    SELECT COUNT(*) INTO existeRelacion
    FROM productoProveedor
    WHERE idProducto = _idProducto
    AND idProveedor = _idProveedor
    AND idProductoProveedor != _idProductoProveedor;

    IF existeRelacion > 0 THEN
        RETURN FALSE;
    ELSE
        UPDATE productoProveedor
        SET idProducto = _idProducto,
            idProveedor = _idProveedor,
            precioCompra = _precioCompra,
            estadoProductoProveedor = _estadoProductoProveedor
        WHERE idProductoProveedor = _idProductoProveedor;

        IF ROW_COUNT() > 0 THEN
            RETURN TRUE;
        ELSE
            RETURN FALSE;
        END IF;
    END IF;
END$$