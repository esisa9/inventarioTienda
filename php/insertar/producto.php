<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$idCategoria = filter_input(INPUT_POST, "idCategoria", FILTER_VALIDATE_INT);
$nombreProducto = trim(filter_input(INPUT_POST, "nombreProducto", FILTER_UNSAFE_RAW));

$descripcionProducto = trim(filter_input(INPUT_POST, "descripcionProducto", FILTER_UNSAFE_RAW));
// Si no se escribió nada, lo dejamos como null para la bd
if ($descripcionProducto === false || $descripcionProducto === null || $descripcionProducto === "") {
    $descripcionProducto = null;
}

$estadoProducto = isset($_POST["estadoProducto"]) ? 1 : 0;

// Validación de datos requeridos
if ($idCategoria === false || $idCategoria === null || $nombreProducto === "" || $estadoProducto === null) {
    header("Location: ../../views/formularioInsertarProducto.php?error=datosInvalidos");
    exit();
}

//Llamado a la función insert
try {
    $sentencia = $config->prepare("SELECT insertarProducto(?,?,?,?) AS resultado;");
    $sentencia->execute([$idCategoria,$nombreProducto,$descripcionProducto,$estadoProducto]);
    $resultado = $sentencia -> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarProducto.php?status=ok");
        exit();
    } else {
        // Redirección en caso de fallo en la inserción.
        header("Location: ../../views/formularioInsertarProducto.php?error=falloInsercion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al insertar producto: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioInsertarProducto.php?error=excepcion");
    exit();
}
?>