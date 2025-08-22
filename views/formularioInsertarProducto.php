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
            $error_message = 'Error: No se pudo registrar el producto. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
}

// Obtener las categorías disponibles para el <select>
try {
    $sentencia = $config->query("SELECT idCategoria, nombreCategoria FROM categoria WHERE estadoCategoria = 1 ORDER BY nombreCategoria");
    $categorias = $sentencia->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = 'Error al cargar las categorías: ' . $e->getMessage();
    $categorias = [];
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow p-4">
                <h2 class="card-title text-center mb-4">Registro de Producto</h2>
                
                <form action="../php/insertar/producto.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="idCategoria" class="form-label">Categoría:</label>
                        <select name="idCategoria" id="idCategoria" class="form-control" required>
                            <option value="">-- Seleccione una Categoría --</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo htmlspecialchars($categoria['idCategoria']); ?>">
                                    <?php echo htmlspecialchars($categoria['nombreCategoria']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nombreProducto" class="form-label">Nombre del Producto:</label>
                        <input type="text" class="form-control" id="nombreProducto" name="nombreProducto" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcionProducto" class="form-label">Descripción (Opcional):</label>
                        <textarea class="form-control" id="descripcionProducto" name="descripcionProducto" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoProducto" name="estadoProducto" value="1" checked>
                        <label class="form-check-label" for="estadoProducto">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Registrar
                        </button>
                        <a href="listarProducto.php" class="btn btn-secondary">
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