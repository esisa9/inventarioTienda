<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$idProducto = filter_input(INPUT_POST, "idProducto", FILTER_VALIDATE_INT);
$idProveedor = filter_input(INPUT_POST, "idProveedor", FILTER_VALIDATE_INT);
$precioCompra = filter_input(INPUT_POST, "precioCompra", FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$estadoProductoProveedor = isset($_POST["estadoProductoProveedor"]) ? 1 : 0;

// Validación de datos requeridos
if ($idProducto === false || $idProducto === null || $idProveedor === false || $idProveedor === null || $precioCompra === false || $precioCompra === null || $estadoProductoProveedor === null) {
    header("Location: ../../views/formularioInsertarProductoProveedor.php?idProveedor=" . urlencode($idProveedor) . "&error=datosInvalidos");
    exit();
}

//Llamado a la función insert
try {
    $sentencia = $config->prepare("SELECT insertarProductoProveedor(?,?,?,?) AS resultado;");
    $sentencia->execute([$idProducto,$idProveedor,$precioCompra,$estadoProductoProveedor]);
    $resultado = $sentencia -> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarProductoProveedor.php?idProveedor=" . urlencode($idProveedor) . "&status=ok");
        exit();
    } else {
        // Redirección en caso de fallo en la inserción.
        header("Location: ../../views/formularioInsertarProductoProveedor.php?idProveedor=" . urlencode($idProveedor) . "&error=falloInsercion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al insertar productoProveedor: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioInsertarProductoProveedor.php?idProveedor=" . urlencode($idProveedor) . "&error=excepcion");
    exit();
}
?>