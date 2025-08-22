<?php
require_once "../config/session.php";
$tituloPagina = "Productos";
include_once "partials/encabezado.php"; 


// Obtiene la conexión a la base de datos.
$config = getDB();

// Variable para almacenar los productos.
$productos = [];
$buscar = "";

// Verifica si se ha enviado un término de búsqueda en el formulario.
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    // Escapa el término de búsqueda para evitar problemas en la consulta.
    $buscar = htmlspecialchars(trim($_GET['buscar'] ?? ""));
    $termino_busqueda = "%" . $buscar . "%"; // Usa comodines para buscar coincidencias parciales.
    
    // Prepara la consulta SQL para evitar inyecciones SQL.
    $sentencia = $config->prepare("
        SELECT p.idProducto, c.nombreCategoria, p.nombreProducto, p.descripcionProducto, p.stockActual, p.estadoProducto 
        FROM producto p 
        JOIN categoria c ON p.idCategoria = c.idCategoria 
        WHERE p.nombreProducto LIKE :buscar 
        ORDER BY p.idProducto
    ");
    
    // Vincula el valor del término de búsqueda a la consulta.
    $sentencia->bindParam(':buscar', $termino_busqueda, PDO::PARAM_STR);
    
    // Ejecuta la consulta.
    $sentencia->execute();
    
    // Obtiene los resultados.
    $productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

} else {
    // Si no hay término de búsqueda, se obtienen todos los productos.
    $sentencia = $config->query("
        SELECT p.idProducto, c.nombreCategoria, p.nombreProducto, p.descripcionProducto, p.stockActual, p.estadoProducto 
        FROM producto p 
        JOIN categoria c ON p.idCategoria = c.idCategoria 
        ORDER BY p.idProducto
    ");
    $productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center w-100">Gestión de Productos</h2>
</div>

<div class="d-flex flex-wrap justify-content-between mb-3">
    <div class="mb-2">
        <a href="formularioInsertarProducto.php" class="btn btn-success">Registrar Producto</a>
        <a href="listarProducto.php" class="btn btn-secondary">Limpiar Búsqueda</a>
        <a href="exportarProductos.php" class="btn btn-outline-danger">Exportar PDF</a>
    </div>
    <form class="d-flex" method="get">
        <input class="form-control me-2" type="search" name="buscar" placeholder="Buscar por nombre" aria-label="Buscar" value="<?php echo htmlspecialchars($buscar); ?>">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
<?php 
// Verifica si hay productos para mostrar.
if (empty($productos)): 
?>
    <div class="col-12 text-center">
        <p class="fs-4 text-muted">No se encontraron productos.</p>
    </div>
<?php 
else:
    // Itera sobre los productos y los muestra en tarjetas.
    foreach ($productos as $producto): 
?>
    <div class="col">
        <div class="card h-100 shadow">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombreProducto']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">Categoría: <?php echo htmlspecialchars($producto['nombreCategoria']); ?></h6>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($producto['descripcionProducto'])); ?></p>
                <p><strong>Stock:</strong> <?php echo htmlspecialchars($producto['stockActual']); ?></p>
                <p><strong>Estado:</strong> <?php echo $producto['estadoProducto'] ? 'Activo' : 'Inactivo'; ?></p>
                <a href="formularioActualizarProducto.php?idProducto=<?php echo htmlspecialchars($producto['idProducto']); ?>" class="btn btn-primary">Editar</a>
            </div>
        </div>
    </div>
<?php 
    endforeach; 
endif;
?>
</div>

<?php include_once "partials/pie.php"; ?>