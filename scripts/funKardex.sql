DELIMITER $$
DROP FUNCTION IF EXISTS `insertarKardex`$$
CREATE FUNCTION `insertarKardex`(
    _idProductoProveedor INT,
    _tipoMovimiento ENUM('ENTRADA', 'SALIDA'),
    _cantidad INT,
    _observacion TEXT,
    _estadoKardex TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE _precioCompra DECIMAL(10,2);
    DECLARE _valorTotal DECIMAL(10,2);
    DECLARE _stockActual INT;
    DECLARE _idProducto INT;

    -- Validar que la cantidad sea positiva
    IF _cantidad <= 0 THEN
        RETURN FALSE;
    END IF;

    -- Obtener el precio del productoProveedor
    SELECT pp.precioCompra, pp.idProducto INTO _precioCompra, _idProducto
    FROM productoProveedor pp
    WHERE pp.idProductoProveedor = _idProductoProveedor
    LIMIT 1;

    IF _precioCompra IS NULL THEN
        RETURN FALSE;
    END IF;

    -- Validar stock si es salida
    IF _tipoMovimiento = 'SALIDA' THEN
        -- Obtener stock si es salida
        SELECT stockActual INTO _stockActual
        FROM producto
        WHERE idProducto = _idProducto
        LIMIT 1;

        IF _cantidad > _stockActual THEN
            RETURN FALSE;
        END IF;
    END IF;

    -- Calcular valor total
    SET _valorTotal = _cantidad * _precioCompra;

    -- Insertar movimiento en el kardex
    INSERT INTO kardex(idProductoProveedor, tipoMovimiento, cantidad, ValorTotal, fechaMovimiento, observacion, estadoKardex)
    VALUES (_idProductoProveedor, _tipoMovimiento, _cantidad, _valorTotal, NOW(), _observacion, _estadoKardex);

    RETURN TRUE;
END$$
