DELIMITER $$
DROP FUNCTION IF EXISTS `insertarUsuario`$$
CREATE FUNCTION `insertarUsuario`(
    _nombreUsuario VARCHAR(100),
    _correoUsuario VARCHAR(250),
    _contrasenaUsuario VARCHAR(255)
)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE existe INT;
    DECLARE nuevoId INT;

    SELECT COUNT(*) INTO existe
    FROM usuario
    WHERE LOWER(nombreUsuario) = LOWER(_nombreUsuario) OR LOWER(correoUsuario) = LOWER(_correoUsuario);

    IF existe > 0 THEN
        RETURN 0;
    ELSE
        INSERT INTO usuario(nombreUsuario, correoUsuario, contrasenaUsuario)
        VALUES (_nombreUsuario, _correoUsuario, _contrasenaUsuario);

        SET nuevoId = LAST_INSERT_ID();

        RETURN nuevoId;
    END IF;
END$$

DELIMITER $$
DROP FUNCTION IF EXISTS `actualizarUsuario`$$
CREATE FUNCTION `actualizarUsuario`(
    _idUsuario INT,
    _nombreUsuario VARCHAR(100),
    _correoUsuario VARCHAR(250),
    _contrasenaUsuario VARCHAR(255)
)
RETURNS TINYINT(1)
BEGIN
    DECLARE existeNombre INT;
    DECLARE existeCorreo INT;

    -- verificar que el nombre no esté en uso por otro usuario
    SELECT COUNT(*) INTO existeNombre
    FROM usuario
    WHERE LOWER(nombreUsuario) = LOWER(_nombreUsuario)
    AND idUsuario != _idUsuario;

    -- verificar que el correo no esté en uso por otro usuario
    SELECT COUNT(*) INTO existeCorreo
    FROM usuario
    WHERE LOWER(correoUsuario) = LOWER(_correoUsuario)
    AND idUsuario != _idUsuario;

    IF existeNombre > 0 THEN
        RETURN FALSE;
    ELSEIF existeCorreo > 0 THEN
        RETURN FALSE;
    ELSE
        UPDATE usuario
        SET nombreUsuario = _nombreUsuario,
            correoUsuario = _correoUsuario,
            contrasenaUsuario = _contrasenaUsuario
        WHERE idUsuario = _idUsuario;

        IF ROW_COUNT() > 0 THEN
            RETURN TRUE;
        ELSE
            RETURN FALSE;
        END IF;
    END IF;
END$$