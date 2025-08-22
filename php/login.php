<?php
session_start();
require_once '../config/config.php';
require_once '../class/userClass.php';

$userClass = new userClass();

// Obtener datos del formulario de login
$nombreUsuario = trim(filter_input(INPUT_POST, 'nombreUsuario', FILTER_UNSAFE_RAW));
$password = trim(filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW));

// Validar que los campos no estén vacíos
if (empty($nombreUsuario) || empty($password)) {
    header("Location: ../index.php?error=datosInvalidos");
    exit();
}


try{

    // Autenticar al usuario
$idUsuario = $userClass->userLogin($nombreUsuario, $password);

if ($idUsuario) {
    // Login exitoso, redirigir a la página principal del sistema
    header("Location: ../views/home.php?status=ok"); // Redirección a la vista de home
    exit();
} else {
    // Login fallido, redirigir de nuevo a la página principal con error
    header("Location: ../index.php?error=credencialesIncorrectas");
    exit();
}
} catch (PDOException $e) {
    error_log("Error en login.php: " . $e->getMessage());
    header("Location: ../index.php?error=errorServidor");
    exit();
}
?>