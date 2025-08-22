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
        case 'falloInsercion':
            $error_message = 'Error: No se pudo registrar el movimiento de kardex. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
}

// Obtener los productos y proveedores para el <select>
try {
    $sentencia = $config->query("
        SELECT 
            pp.idProductoProveedor,
            p.nombreProducto,
            pr.nombreProveedor
        FROM productoProveedor pp
        JOIN producto p ON pp.idProducto = p.idProducto
        JOIN proveedor pr ON pp.idProveedor = pr.idProveedor
        WHERE pp.estadoProductoProveedor = 1
        ORDER BY p.nombreProducto
    ");
    $productosProveedor = $sentencia->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = 'Error al cargar productos y proveedores: ' . $e->getMessage();
    $productosProveedor = [];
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
                <h2 class="card-title text-center mb-4">Registro de Kardex</h2>
                
                <form action="../php/insertar/kardex.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="idProductoProveedor" class="form-label">Producto y Proveedor:</label>
                        <select name="idProductoProveedor" id="idProductoProveedor" class="form-control" required>
                            <option value="">-- Seleccione un Producto y Proveedor --</option>
                            <?php foreach ($productosProveedor as $item): ?>
                                <option value="<?php echo htmlspecialchars($item['idProductoProveedor']); ?>">
                                    <?php echo htmlspecialchars($item['nombreProducto'] . ' (Proveedor: ' . $item['nombreProveedor'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tipoMovimiento" class="form-label">Tipo de Movimiento:</label>
                        <select name="tipoMovimiento" id="tipoMovimiento" class="form-control" required>
                            <option value="">-- Seleccione el tipo --</option>
                            <option value="ENTRADA">ENTRADA</option>
                            <option value="SALIDA">SALIDA</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad:</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" required min="1">
                    </div>

                    <div class="mb-3">
                        <label for="observacion" class="form-label">Observación (Opcional):</label>
                        <textarea class="form-control" id="observacion" name="observacion" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoKardex" name="estadoKardex" value="1" checked>
                        <label class="form-check-label" for="estadoKardex">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Registrar
                        </button>
                        <a href="listarKardex.php" class="btn btn-secondary">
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