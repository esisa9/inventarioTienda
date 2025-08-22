<?php
// Define el título de la página y carga los archivos de cabecera y configuración.

$tituloPagina = "Categorías";
require_once "../config/session.php";
include_once "partials/encabezado.php"; 

// Obtiene la conexión a la base de datos.
$config = getDB();

// Variable para almacenar las categorías.
$categorias = [];
$buscar = "";

// Si hay un término de búsqueda, se ejecuta una consulta preparada.
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
// Procesa el término de búsqueda de forma segura, eliminando espacios y protegiendo contra XSS.
$buscar = htmlspecialchars(trim($_GET['buscar']));

    // Usa comodines para buscar coincidencias parciales.
    $termino_busqueda = "%" . $buscar . "%"; 
    
    // Prepara la consulta SQL para prevenir inyecciones SQL.
    $sentencia = $config->prepare("
        SELECT idCategoria, nombreCategoria, estadoCategoria 
        FROM categoria 
        WHERE nombreCategoria LIKE :buscar 
        ORDER BY idCategoria
    ");
    
    // Vincula el valor del término de búsqueda a la consulta.
    $sentencia->bindParam(':buscar', $termino_busqueda, PDO::PARAM_STR);
    
    // Ejecuta la consulta.
    $sentencia->execute();
    
    // Obtiene los resultados.
    $categorias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

} else {
    // Si no hay término de búsqueda, se obtienen todas las categorías.
    $sentencia = $config->query("
        SELECT idCategoria, nombreCategoria, estadoCategoria 
        FROM categoria 
        ORDER BY idCategoria
    ");
    $categorias = $sentencia->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!-- Sección del encabezado y botones de acción -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center w-100">Gestión de Categorías</h2>
</div>

<div class="d-flex flex-wrap justify-content-between mb-3">
    <div class="mb-2">
        <a href="formularioInsertarCategoria.php" class="btn btn-success">Registrar Categoría</a>
        <a href="listarCategoria.php" class="btn btn-secondary">Limpiar Búsqueda</a>
    </div>
    <form class="d-flex" method="get">
        <input class="form-control me-2" type="search" name="buscar" placeholder="Buscar por nombre" aria-label="Buscar" value="<?php echo htmlspecialchars($buscar); ?>">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<!-- Sección de visualización de categorías en una tabla -->
<div class="table-responsive">
    <table class="table table-striped table-hover shadow-sm">
        <thead>
            <tr class="table-dark">
                <th scope="col">#</th>
                <th scope="col">Nombre</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Verifica si hay categorías para mostrar.
            if (empty($categorias)): 
            ?>
                <tr>
                    <td colspan="4" class="text-center text-muted fs-5">No se encontraron categorías.</td>
                </tr>
            <?php 
            else:
                // Itera sobre las categorías y las muestra en filas de la tabla.
                foreach ($categorias as $categoria): 
            ?>
                <tr>
                    <th scope="row"><?php echo htmlspecialchars($categoria['idCategoria']); ?></th>
                    <td><?php echo htmlspecialchars($categoria['nombreCategoria']); ?></td>
                    <td><?php echo $categoria['estadoCategoria'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-danger">Inactivo</span>'; ?></td>
                    <td>
                        <a href="formularioActualizarCategoria.php?idCategoria=<?php echo htmlspecialchars($categoria['idCategoria']); ?>" class="btn btn-primary btn-sm">Editar</a>
                    </td>
                </tr>
            <?php 
                endforeach; 
            endif;
            ?>
        </tbody>
    </table>
</div>

<?php include_once "partials/pie.php"; ?>