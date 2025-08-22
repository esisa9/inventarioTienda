<?php
// Incluimos los archivos necesarios
require_once '../config/config.php';
require_once '../class/userClass.php';

// Verificamos si la sesión ya está iniciada antes de continuar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userClass = new userClass();

// Obtener y sanitizar datos del formulario de registro
$nombreUsuario = filter_input(INPUT_POST, 'nombreUsuario', FILTER_UNSAFE_RAW);
$correoUsuario = filter_input(INPUT_POST, 'correoUsuario', FILTER_VALIDATE_EMAIL);
$password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

// Validar que los campos no estén vacíos y el correo sea válido
if (empty($nombreUsuario) || $correoUsuario === false || empty($password)) {
    // Redirigir si los datos son inválidos, sin el código de estado HTTP para mayor compatibilidad
    header("Location: ../index.php?error=datosInvalidos");
    exit();
}

try {
    // Hasheamos la contraseña antes de pasarla a la función
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Registrar al nuevo usuario y capturar el resultado booleano
    $registroExitoso = $userClass->userRegistration($nombreUsuario, $correoUsuario, $passwordHash);

    if ($registroExitoso) {
        // Registro exitoso, redirigir a la página principal con un mensaje de éxito
        session_destroy();
        header("Location: ../index.php?status=ok");
        exit();
    } else {
        // Registro fallido por unicidad (usuario/correo ya existen)
        header("Location: ../index.php?error=usuarioExistente");
        exit();
    }
} catch (PDOException $e) {
    // Captura y muestra errores de la base de datos.
    // **IMPORTANTE**: Quita esta línea en producción
    //echo "Error de la base de datos: " . $e->getMessage();
    error_log("Error en registro.php: " . $e->getMessage());
    exit();
}
