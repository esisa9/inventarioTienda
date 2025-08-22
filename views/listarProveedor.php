<?php
// Define el título de la página y carga los archivos de cabecera y configuración.
require_once "../config/session.php";
$tituloPagina = "Proveedores";
include_once "partials/encabezado.php"; 

// Obtiene la conexión a la base de datos.
$config = getDB();

// Variable para almacenar los proveedores.
$proveedores = [];
$buscar = "";

// Si hay un término de búsqueda, se ejecuta una consulta preparada.
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
// Procesa el término de búsqueda de forma segura, eliminando espacios y protegiendo contra XSS.
$buscar = htmlspecialchars(trim($_GET['buscar'] ?? ""));

    // Usa comodines para buscar coincidencias parciales.
    $termino_busqueda = "%" . $buscar . "%"; 
    
    // Prepara la consulta SQL para prevenir inyecciones SQL.
    $sentencia = $config->prepare("
        SELECT idProveedor, nombreProveedor, telefonoProveedor, correoProveedor, direccionProveedor, estadoProveedor 
        FROM proveedor 
        WHERE nombreProveedor LIKE :buscar 
        ORDER BY idProveedor
    ");
    
    // Vincula el valor del término de búsqueda a la consulta.
    $sentencia->bindParam(':buscar', $termino_busqueda, PDO::PARAM_STR);
    
    // Ejecuta la consulta.
    $sentencia->execute();
    
    // Obtiene los resultados.
    $proveedores = $sentencia->fetchAll(PDO::FETCH_ASSOC);

} else {
    // Si no hay término de búsqueda, se obtienen todos los proveedores.
    $sentencia = $config->query("
        SELECT idProveedor, nombreProveedor, telefonoProveedor, correoProveedor, direccionProveedor, estadoProveedor 
        FROM proveedor 
        ORDER BY idProveedor
    ");
    $proveedores = $sentencia->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!-- Sección del encabezado y botones de acción -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center w-100">Gestión de Proveedores</h2>
</div>

<div class="d-flex flex-wrap justify-content-between mb-3">
    <div class="mb-2">
        <a href="formularioInsertarProveedor.php" class="btn btn-success">Registrar Proveedor</a>
        <a href="listarProveedor.php" class="btn btn-secondary">Limpiar Búsqueda</a>
    </div>
    <form class="d-flex" method="get">
        <input class="form-control me-2" type="search" name="buscar" placeholder="Buscar por nombre" aria-label="Buscar" value="<?php echo htmlspecialchars($buscar); ?>">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<!-- Sección de visualización de proveedores en tarjetas -->
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php 
// Verifica si hay proveedores para mostrar.
if (empty($proveedores)): 
?>
    <div class="col-12 text-center">
        <p class="fs-4 text-muted">No se encontraron proveedores.</p>
    </div>
<?php 
else:
    // Itera sobre los proveedores y los muestra en tarjetas.
    foreach ($proveedores as $proveedor): 
?>
    <div class="col">
        <div class="card h-100 shadow">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($proveedor['nombreProveedor']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">Teléfono: <?php echo htmlspecialchars($proveedor['telefonoProveedor']); ?></h6>
                <p class="card-text">Correo: <?php echo htmlspecialchars($proveedor['correoProveedor']); ?></p>
                <p class="card-text">Dirección: <?php echo htmlspecialchars($proveedor['direccionProveedor']); ?></p>
                <p><strong>Estado:</strong> <?php echo $proveedor['estadoProveedor'] ? 'Activo' : 'Inactivo'; ?></p>
                <a href="formularioActualizarProveedor.php?idProveedor=<?php echo htmlspecialchars($proveedor['idProveedor']); ?>" class="btn btn-primary">Editar</a>
                <a href="listarProductoProveedor.php?idProveedor=<?php echo $proveedor['idProveedor']; ?>" class="btn btn-primary btn-sm">Gestionar Productos</a>
            </div>
        </div>
    </div>
<?php 
    endforeach; 
endif;
?>
</div>

<?php include_once "partials/pie.php"; ?>