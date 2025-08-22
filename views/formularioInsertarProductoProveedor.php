<?php
// Incluye el encabezado y la conexión a la base de datos
require_once "../config/session.php";
include_once "partials/encabezado.php";
$config = getDB();

// Obtener el idProveedor desde la URL
$idProveedor = filter_input(INPUT_GET, "idProveedor", FILTER_VALIDATE_INT);
if ($idProveedor === false || $idProveedor === null) {
    header("Location: listarProveedor.php");
    exit();
}

// Lógica para mostrar mensajes de error desde el backend
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'datosInvalidos':
            $error_message = 'Error: Los datos proporcionados no son válidos. Por favor, revisa el formulario.';
            break;
        case 'falloInsercion':
            $error_message = 'Error: No se pudo registrar la relación. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
}

// Obtener las listas de productos y proveedores para los selectores
try {
    // Obtener productos
    $sentenciaProductos = $config->query("SELECT idProducto, nombreProducto FROM producto WHERE estadoProducto = 1 ORDER BY nombreProducto");
    $productos = $sentenciaProductos->fetchAll(PDO::FETCH_ASSOC);

    /*// Obtener proveedores
    $sentenciaProveedores = $config->query("SELECT idProveedor, nombreProveedor FROM proveedor WHERE estadoProveedor = 1 ORDER BY nombreProveedor");
    $proveedores = $sentenciaProveedores->fetchAll(PDO::FETCH_ASSOC);*/

} catch (Exception $e) {
    $error_message = 'Error al cargar los datos de productos: ' . $e->getMessage();
    $productos = [];
    //$proveedores = [];
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow p-4">
                <h2 class="card-title text-center mb-4">Registro de Producto por Proveedor</h2>
                
                <form action="../php/insertar/productoProveedor.php" method="POST">

                <!-- Campo oculto para el idProveedor -->
                    <input type="hidden" name="idProveedor" value="<?php echo $idProveedor; ?>">
                    
                    <div class="mb-3">
                        <label for="idProducto" class="form-label">Producto:</label>
                        <select name="idProducto" id="idProducto" class="form-control" required>
                            <option value="">-- Seleccione un Producto --</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo htmlspecialchars($producto['idProducto']); ?>">
                                    <?php echo htmlspecialchars($producto['nombreProducto']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="precioCompra" class="form-label">Precio de Compra:</label>
                        <input type="number" step="0.01" class="form-control" id="precioCompra" name="precioCompra" required>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoProductoProveedor" name="estadoProductoProveedor" value="1" checked>
                        <label class="form-check-label" for="estadoProductoProveedor">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Registrar
                        </button>
                        <a href="listarProductoProveedor.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Se incluye el pie de página
include_once "partials/pie.php";
?>