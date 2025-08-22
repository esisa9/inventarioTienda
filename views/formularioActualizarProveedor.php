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
            $error_message = 'Error: No se pudo actualizar el proveedor. Inténtalo de nuevo.';
            break;
        case 'excepcion':
            $error_message = 'Ocurrió un error inesperado al procesar la solicitud.';
            break;
        default:
            $error_message = 'Ocurrió un error desconocido.';
            break;
    }
}

// Obtener el ID del proveedor a actualizar desde la URL
$idProveedor = filter_input(INPUT_GET, "idProveedor", FILTER_VALIDATE_INT);

if ($idProveedor === false || $idProveedor === null) {
    header("Location: listarProveedor.php");
    exit();
}

// Obtener los datos del proveedor para pre-llenar el formulario
try {
    $sentencia = $config->prepare("
        SELECT idProveedor, nombreProveedor, telefonoProveedor, correoProveedor, direccionProveedor, estadoProveedor
        FROM proveedor
        WHERE idProveedor = ?
    ");
    $sentencia->execute([$idProveedor]);
    $proveedor = $sentencia->fetch(PDO::FETCH_ASSOC);

    if (!$proveedor) {
        header("Location: listarProveedor.php");
        exit();
    }
} catch (Exception $e) {
    $error_message = 'Error al cargar los datos del proveedor: ' . $e->getMessage();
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
                <h2 class="card-title text-center mb-4">Actualizar Proveedor</h2>
                
                <form action="../php/actualizar/proveedor.php" method="POST">
                    <!-- Campo oculto para enviar el ID del proveedor -->
                    <input type="hidden" name="idProveedor" value="<?php echo htmlspecialchars($proveedor['idProveedor']); ?>">
                    
                    <div class="mb-3">
                        <label for="nombreProveedor" class="form-label">Nombre del Proveedor:</label>
                        <input type="text" class="form-control" id="nombreProveedor" name="nombreProveedor" value="<?php echo htmlspecialchars($proveedor['nombreProveedor']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telefonoProveedor" class="form-label">Teléfono:</label>
                        <input type="number" class="form-control" id="telefonoProveedor" name="telefonoProveedor" value="<?php echo htmlspecialchars($proveedor['telefonoProveedor']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="correoProveedor" class="form-label">Correo Electrónico:</label>
                        <input type="email" class="form-control" id="correoProveedor" name="correoProveedor" value="<?php echo htmlspecialchars($proveedor['correoProveedor']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="direccionProveedor" class="form-label">Dirección:</label>
                        <input type="text" class="form-control" id="direccionProveedor" name="direccionProveedor" value="<?php echo htmlspecialchars($proveedor['direccionProveedor']); ?>" required>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="estadoProveedor" name="estadoProveedor" value="1" <?php echo ($proveedor['estadoProveedor'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="estadoProveedor">Estado Activo</label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Guardar Cambios
                        </button>
                        <a href="listarProveedor.php" class="btn btn-secondary">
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