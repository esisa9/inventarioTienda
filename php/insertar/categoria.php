<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$nombreCategoria = trim(filter_input(INPUT_POST, "nombreCategoria", FILTER_UNSAFE_RAW));
$estadoCategoria = isset($_POST["estadoCategoria"]) ? 1 : 0;

// Validación de datos requeridos
if ($nombreCategoria === "" || $estadoCategoria === null) {
    header("Location: ../../views/formularioInsertarCategoria.php?error=datosInvalidos");
    exit();
}

//Llamado a la función insert
try {
    $sentencia = $config->prepare("SELECT insertarCategoria(?,?) AS resultado;");
    $sentencia->execute([$nombreCategoria,$estadoCategoria]);
    $resultado = $sentencia-> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarCategoria.php?status=ok");
        exit();
    } else {
        header("Location: ../../views/formularioInsertarCategoria.php?error=falloInsercion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al insertar categoría: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioInsertarCategoria.php?error=excepcion");
    exit();
}
?>