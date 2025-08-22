DELIMITER $$
DROP TRIGGER IF EXISTS `trgActualizarStock`$$
CREATE TRIGGER `trgActualizarStock`
AFTER INSERT ON kardex
FOR EACH ROW
BEGIN
    DECLARE _idProducto INT;

    SELECT idProducto INTO _idProducto
    FROM productoProveedor
    WHERE idProductoProveedor = NEW.idProductoProveedor;

    -- Actualizar el stock del producto
    UPDATE producto
    SET stockActual = stockActual + CASE
        WHEN NEW.tipoMovimiento = 'ENTRADA' THEN NEW.cantidad
        WHEN NEW.tipoMovimiento = 'SALIDA' THEN -NEW.cantidad
        ELSE 0
    END
    WHERE idProducto = _idProducto;
END$$