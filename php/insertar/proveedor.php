<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$nombreProveedor = trim(filter_input(INPUT_POST, "nombreProveedor", FILTER_UNSAFE_RAW));
$telefonoProveedor = trim(filter_input(INPUT_POST, "telefonoProveedor", FILTER_UNSAFE_RAW));
$correoProveedor = trim(filter_input(INPUT_POST, "correoProveedor", FILTER_UNSAFE_RAW));
$direccionProveedor = trim(filter_input(INPUT_POST, "direccionProveedor", FILTER_UNSAFE_RAW));
$estadoProveedor = isset($_POST["estadoProveedor"]) ? 1 : 0;

// Validación de datos requeridos
if ($nombreProveedor === "" || $telefonoProveedor === "" || $correoProveedor === "" || $direccionProveedor === "" || $estadoProveedor === null) {
    header("Location: ../../views/formularioInsertarProveedor.php?error=datosInvalidos");
    exit();
}

//Llamado a la función insert
try {
    $sentencia = $config->prepare("SELECT insertarProveedor(?,?,?,?,?) AS resultado;");
    $sentencia->execute([$nombreProveedor,$telefonoProveedor,$correoProveedor,$direccionProveedor,$estadoProveedor]);
    $resultado = $sentencia-> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarProveedor.php?status=ok");
        exit();
    } else {
        // Redirección en caso de fallo en la inserción.
        header("Location: ../../views/formularioInsertarProveedor.php?error=falloInsercion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al insertar proveedor: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioInsertarProveedor.php?error=excepcion");
    exit();
}
?>