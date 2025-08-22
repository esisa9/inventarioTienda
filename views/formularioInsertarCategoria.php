<?php
// Se incluye el encabezado y la conexión a la base de datos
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
            $error_message = 'Error: No se pudo registrar la categoría. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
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
                <h2 class="card-title text-center mb-4">Registro de Categoría</h2>
                
                <!-- El formulario envía los datos a la URL correcta -->
                <form action="../php/insertar/categoria.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="nombreCategoria" class="form-label">Nombre de la Categoría:</label>
                        <input type="text" class="form-control" id="nombreCategoria" name="nombreCategoria" required>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoCategoria" name="estadoCategoria" value="1" checked>
                        <label class="form-check-label" for="estadoCategoria">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Registrar
                        </button>
                        <!-- Botón para volver al listado de categorías -->
                        <a href="listarCategoria.php" class="btn btn-secondary">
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