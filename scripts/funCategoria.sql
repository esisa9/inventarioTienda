DELIMITER $$
DROP FUNCTION IF EXISTS `insertarCategoria`$$
CREATE FUNCTION `insertarCategoria`(
    _nombreCategoria VARCHAR(200),
    _estadoCategoria TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    -- Verificar si ya existe una categoria con el mismo nombre
    SELECT COUNT(*) INTO existe
    FROM categoria
    WHERE LOWER(nombreCategoria) = LOWER(_nombreCategoria);

    IF existe = 0 THEN
        INSERT INTO categoria (nombreCategoria, estadoCategoria)
        VALUES (_nombreCategoria, _estadoCategoria);

        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;
END$$


DELIMITER $$
DROP FUNCTION IF EXISTS `actualizarCategoria`$$
CREATE FUNCTION `actualizarCategoria`(
    _idCategoria INT,
    _nombreCategoria VARCHAR(200),
    _estadoCategoria TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    SELECT COUNT(*) INTO existe
    FROM categoria
    WHERE LOWER(nombreCategoria) = LOWER(_nombreCategoria)
    AND idCategoria != _idCategoria;

    IF existe > 0 THEN
        RETURN FALSE;
    ELSE
        UPDATE categoria
        SET nombreCategoria = _nombreCategoria,
            estadoCategoria = _estadoCategoria
        WHERE idCategoria = _idCategoria;

        IF ROW_COUNT() > 0 THEN
            RETURN TRUE;
        ELSE
            RETURN FALSE;
        END IF;
    END IF;
END$$

