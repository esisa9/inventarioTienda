<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$idCategoria = filter_input(INPUT_POST, "idCategoria", FILTER_VALIDATE_INT);
$nombreCategoria = trim(filter_input(INPUT_POST, "nombreCategoria", FILTER_UNSAFE_RAW));
$estadoCategoria = isset($_POST["estadoCategoria"]) ? 1 : 0;

// Validación de datos requeridos
if ($idCategoria === false || $idCategoria === null || $nombreCategoria === "" || $estadoCategoria === null) {
    header("Location: ../../views/formularioActualizarCategoria.php?idCategoria=" . urlencode($idCategoria) . "&error=datosInvalidos");
    exit();
}

//Llamado a la función update
try {
    $sentencia = $config->prepare("SELECT actualizarCategoria(?,?,?) AS resultado;");
    $sentencia->execute([$idCategoria,$nombreCategoria,$estadoCategoria]);
    $resultado = $sentencia->fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarCategoria.php?status=ok");
        exit();
    } else {
        header("Location: ../../views/formularioActualizarCategoria.php?idCategoria=" . urlencode($idCategoria) . "&error=falloActualizacion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al actualizar categoría: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioActualizarCategoria.php?idCategoria=" . urlencode($idCategoria) . "&error=excepcion");
    exit();
}
?>