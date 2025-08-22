<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$idProducto = filter_input(INPUT_POST, "idProducto", FILTER_VALIDATE_INT);
$idCategoria = filter_input(INPUT_POST, "idCategoria", FILTER_VALIDATE_INT);
$nombreProducto = trim(filter_input(INPUT_POST, "nombreProducto", FILTER_UNSAFE_RAW));

$descripcionProducto = trim(filter_input(INPUT_POST, "descripcionProducto", FILTER_UNSAFE_RAW));
// Si no se escribió nada, lo dejamos como null para la bd
if ($descripcionProducto === false || $descripcionProducto === null || $descripcionProducto === "") {
    $descripcionProducto = null;
}

$estadoProducto = isset($_POST["estadoProducto"]) ? 1 : 0;

// Validación de datos requeridos
if ($idProducto === false || $idProducto === null || $idCategoria === false || $idCategoria === null || $nombreProducto === "" || $estadoProducto === null) {
    header("Location: ../../views/formularioActualizarProducto.php?idProducto=" . urlencode($idProducto) . "&error=datosInvalidos");
    exit();
}

//Llamado a la función update
try {
    $sentencia = $config->prepare("SELECT actualizarProducto(?,?,?,?,?) AS resultado;");
    $sentencia->execute([$idProducto,$idCategoria,$nombreProducto,$descripcionProducto,$estadoProducto]);
    $resultado = $sentencia -> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarProducto.php?status=ok");
        exit();
    } else {
        header("Location: ../../views/formularioActualizarProducto.php?idProducto=" . urlencode($idProducto) . "&error=falloActualizacion");
        exit();
    }
} catch (Exception $e) {
    // Redirección en caso de una excepción (error en la base de datos, etc.).
    error_log("Error al actualizar producto: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioActualizarProducto.php?idProducto=" . urlencode($idProducto) . "&error=excepcion");
    exit();
}
?>