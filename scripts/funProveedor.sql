DELIMITER $$
DROP FUNCTION IF EXISTS `insertarProveedor`$$
CREATE FUNCTION `insertarProveedor`(
    _nombreProveedor VARCHAR(150),
    _telefonoProveedor VARCHAR(20),
    _correoProveedor VARCHAR(250),
    _direccionProveedor VARCHAR(255),
    _estadoProveedor TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    SELECT COUNT(*) INTO existe
    FROM proveedor
    WHERE LOWER(correoProveedor) = LOWER(_correoProveedor);

    IF existe = 0 THEN
        INSERT INTO proveedor (nombreProveedor, telefonoProveedor, correoProveedor, direccionProveedor, estadoProveedor)
        VALUES (_nombreProveedor, _telefonoProveedor, _correoProveedor, _direccionProveedor, _estadoProveedor);
    
        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;
END$$

DELIMITER $$
DROP FUNCTION IF EXISTS `actualizarProveedor`$$
CREATE FUNCTION `actualizarProveedor`(
    _idProveedor INT,
    _nombreProveedor VARCHAR(150),
    _telefonoProveedor VARCHAR(20),
    _correoProveedor VARCHAR(250),
    _direccionProveedor VARCHAR(255),
    _estadoProveedor TINYINT(1)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existe INT;

    -- validar si el correo ya existe
    SELECT COUNT(*) INTO existe
    FROM proveedor
    WHERE LOWER(correoProveedor) = LOWER(_correoProveedor)
    AND idProveedor != _idProveedor;

    IF existe > 0 THEN
        RETURN FALSE;
    ELSE
        UPDATE proveedor
        SET nombreProveedor = _nombreProveedor,
            telefonoProveedor = _telefonoProveedor,
            correoProveedor = _correoProveedor,
            direccionProveedor = _direccionProveedor,
            estadoProveedor = _estadoProveedor
        WHERE idProveedor = _idProveedor;

        IF ROW_COUNT() > 0 THEN
            RETURN TRUE;
        ELSE
            RETURN FALSE;
        END IF;
    END IF;
END$$