<?php
// Incluye el encabezado y la conexión a la base de datos
require_once "../config/session.php";
include_once "partials/encabezado.php";
$config = getDB();

// Lógica para mostrar mensajes de error desde el backend
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'datosInvalidos':
            $error_message = 'Error: Los datos proporcionados no son válidos. Por favor, revisa el formulario.';
            break;
        case 'falloActualizacion':
            $error_message = 'Error: No se pudo actualizar la relación. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
}

// Obtener los IDs de la relación y el proveedor desde la URL
$idProductoProveedor = filter_input(INPUT_GET, "idProductoProveedor", FILTER_VALIDATE_INT);
$idProveedor = filter_input(INPUT_GET, "idProveedor", FILTER_VALIDATE_INT);

if ($idProductoProveedor === false || $idProductoProveedor === null || $idProveedor === false || $idProveedor === null) {
    header("Location: listarProveedor.php");
    exit();
}

// Obtener los datos de la relación para pre-llenar el formulario
try {
    $sentenciaRelacion = $config->prepare("
        SELECT pp.idProductoProveedor, pp.idProducto,p.nombreProducto, pr.nombreProveedor, pp.precioCompra, pp.estadoProductoProveedor
        FROM productoProveedor pp
        JOIN producto p ON pp.idProducto = p.idProducto
        JOIN proveedor pr ON pp.idProveedor = pr.idProveedor
        WHERE pp.idProductoProveedor = ?
    ");
    $sentenciaRelacion->execute([$idProductoProveedor]);
    $relacion = $sentenciaRelacion->fetch(PDO::FETCH_ASSOC);

    if (!$relacion) {
        header("Location: listarProductoProveedor.php?idProveedor=" . $idProveedor);
        exit();
    }
    // Obtener lista de productos activos
    $sentenciaProductos = $config->query("SELECT idProducto, nombreProducto FROM producto WHERE estadoProducto = 1 ORDER BY nombreProducto");
    $productos = $sentenciaProductos->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = 'Error al cargar los datos de la relación: ' . $e->getMessage();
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
                <h2 class="card-title text-center mb-4">Actualizar Producto de Proveedor</h2>
                
                <form action="../php/actualizar/productoProveedor.php" method="POST">
                    <!-- Campo oculto para enviar el ID de la relación y del proveedor -->
                    <input type="hidden" name="idProductoProveedor" value="<?php echo htmlspecialchars($relacion['idProductoProveedor']); ?>">
                    <input type="hidden" name="idProveedor" value="<?php echo htmlspecialchars($idProveedor); ?>">
                    
                    <div class="mb-3">
                        <label for="idProducto" class="form-label">Producto:</label>
                        <select name="idProducto" id="idProducto" class="form-control" required>
                            <option value="">-- Seleccione un Producto --</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo htmlspecialchars($producto['idProducto']); ?>"
                                    <?php echo ($producto['idProducto'] == $relacion['idProducto']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($producto['nombreProducto']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="proveedorNombre" class="form-label">Proveedor:</label>
                        <input type="text" class="form-control" id="proveedorNombre" value="<?php echo htmlspecialchars($relacion['nombreProveedor']); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="precioCompra" class="form-label">Precio de Compra:</label>
                        <input type="number" step="0.01" class="form-control" id="precioCompra" name="precioCompra" value="<?php echo htmlspecialchars($relacion['precioCompra']); ?>" required>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoProductoProveedor" name="estadoProductoProveedor" value="1" <?php echo ($relacion['estadoProductoProveedor'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="estadoProductoProveedor">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Guardar Cambios
                        </button>
                        <a href="listarProductoProveedor.php?idProveedor=<?php echo htmlspecialchars($idProveedor); ?>" class="btn btn-secondary">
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