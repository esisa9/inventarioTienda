DELIMITER $$
DROP FUNCTION IF EXISTS `insertarProducto`$$
CREATE FUNCTION `insertarProducto`(
    _idCategoria INT,
    _nombreProducto VARCHAR(150),
    _descripcionProducto TEXT,
    _estadoProducto TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    -- Verificar si ya existe un producto con ese nombre en esa categoria
    SELECT COUNT(*) INTO existe
    FROM producto
    WHERE LOWER(nombreProducto) = LOWER(_nombreProducto)
    AND idCategoria = _idCategoria;

    IF existe = 0 THEN

        INSERT INTO producto(idCategoria, nombreProducto, descripcionProducto, stockActual, estadoProducto)
        VALUES (_idCategoria, _nombreProducto, _descripcionProducto, 0, _estadoProducto);
        RETURN TRUE;

        ELSE 
            RETURN FALSE;
    END IF;
END$$

DELIMITER $$
DROP FUNCTION IF EXISTS `actualizarProducto`$$
CREATE FUNCTION `actualizarProducto`(
    _idProducto INT,
    _idCategoria INT,
    _nombreProducto VARCHAR(150),
    _descripcionProducto TEXT,
    _estadoProducto TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    -- Verificar que no exista otro producto con el mismo nombre en esa categoria
    SELECT COUNT(*) INTO existe
    FROM producto
    WHERE LOWER(nombreProducto) = LOWER(_nombreProducto)
    AND idCategoria = _idCategoria
    AND idProducto != _idProducto;

    IF existe > 0 THEN
        RETURN FALSE;
    ELSE
        UPDATE producto
        SET idCategoria = _idCategoria,
            nombreProducto = _nombreProducto,
            descripcionProducto = _descripcionProducto,
            estadoProducto = _estadoProducto
        WHERE idProducto = _idProducto;

        IF ROW_COUNT() > 0 THEN
            RETURN TRUE;
        ELSE
            RETURN FALSE;
        END IF;
    END IF;
END$$