<?php

//Incluir el archivo de conexión de la db
include_once "../../config/config.php";
$config = getDB();

// Obtener y validar los datos con filter_input
$idProductoProveedor = filter_input(INPUT_POST, "idProductoProveedor", FILTER_VALIDATE_INT);

$tipoMovimiento = filter_input(INPUT_POST, "tipoMovimiento", FILTER_UNSAFE_RAW);
//Convertir a mayusculas
$tipoMovimiento = strtoupper(trim($tipoMovimiento));
//Definir los valores permitidos por el ENUM
$valoresPermitidos = ['ENTRADA','SALIDA'];

$cantidad = filter_input(INPUT_POST, "cantidad", FILTER_VALIDATE_INT);
//$valorTotal = filter_input(INPUT_POST, "valorTotal", FILTER_VALIDATE_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

$observacion = trim(filter_input(INPUT_POST, "observacion", FILTER_UNSAFE_RAW));
// Si no se escribió nada, lo dejamos como null para la bd
if ($observacion === false || $observacion === null || $observacion === "") {
    $observacion = null;
}

$estadoKardex = isset($_POST["estadoKardex"]) ? 1 : 0;


// Validación de datos requeridos
if ($idProductoProveedor === false || $idProductoProveedor === null || $tipoMovimiento === null || !in_array($tipoMovimiento, $valoresPermitidos) || $cantidad === false || $cantidad === null || /*$valorTotal === false || $valorTotal === null ||*/ $estadoKardex === null) {
    header("Location: ../../views/formularioInsertarKardex.php?error=datosInvalidos");
    exit();
}

//Llamado a la función insert
try {
    $sentencia = $config->prepare("SELECT insertarKardex(?,?,?,?,?) AS resultado;");
    $sentencia->execute([$idProductoProveedor,$tipoMovimiento,$cantidad,$observacion,$estadoKardex]);
    $resultado = $sentencia -> fetchColumn();

    //Verificación de la ejecución
    if ($resultado== 1) {
        header ("Location: ../../views/listarKardex.php?status=ok");
        exit();
    } else {
        header("Location: ../../views/formularioInsertarKardex.php?error=falloInsercion");
        exit();
    }
} catch (Exception $e) {
    error_log("Error al insertar kardex: " . $e->getMessage()); // Registrar el error para depuración
    header("Location: ../../views/formularioInsertarKardex.php?error=excepcion");
    exit();
}
?>