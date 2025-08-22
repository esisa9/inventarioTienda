<?php
// Incluye el encabezado y la conexión a la base de datos
require_once "../config/session.php";
$tituloPagina = "Relación productos proveedor";
include_once "partials/encabezado.php";
$config = getDB();

// Obtiene el ID del proveedor desde la URL
$idProveedor = filter_input(INPUT_GET, "idProveedor", FILTER_VALIDATE_INT);

// Redirige si no se proporciona un ID válido
if ($idProveedor === false || $idProveedor === null) {
    header("Location: listarProveedor.php");
    exit();
}

try {
    // Obtener la información del proveedor
    $sentenciaProveedor = $config->prepare("SELECT nombreProveedor FROM proveedor WHERE idProveedor = ?");
    $sentenciaProveedor->execute([$idProveedor]);
    $proveedor = $sentenciaProveedor->fetch(PDO::FETCH_ASSOC);

    if (!$proveedor) {
        // Redirige si el proveedor no existe
        header("Location: listarProveedor.php");
        exit();
    }
    $nombreProveedor = $proveedor['nombreProveedor'];

    // Obtener los productos relacionados con el proveedor
    $sentenciaProductos = $config->prepare("
        SELECT pp.idProductoProveedor, p.nombreProducto, pp.precioCompra, pp.estadoProductoProveedor 
        FROM productoProveedor pp
        JOIN producto p ON pp.idProducto = p.idProducto
        WHERE pp.idProveedor = ?
        ORDER BY p.nombreProducto
    ");
    $sentenciaProductos->execute([$idProveedor]);
    $productos = $sentenciaProductos->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Error: " . $e->getMessage() . "</div></div>";
    exit();
}
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Productos para el Proveedor: <?php echo htmlspecialchars($nombreProveedor); ?></h1>
        <a href="listarProveedor.php" class="btn btn-secondary">Volver a Proveedores</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5>Lista de Productos</h5>
            <a href="formularioInsertarProductoProveedor.php?idProveedor=<?php echo $idProveedor; ?>" class="btn btn-success">
                <i class="fas fa-plus"></i> Agregar Nuevo Producto
            </a>
        </div>
        <div class="card-body">
            <?php if (count($productos) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th scope="col">ID Relación</th>
                                <th scope="col">Producto</th>
                                <th scope="col">Precio Compra</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($producto['idProductoProveedor']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                                    <td>$<?php echo htmlspecialchars($producto['precioCompra']); ?></td>
                                    <td>
                                        <?php if ($producto['estadoProductoProveedor'] == 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="formularioActualizarProductoProveedor.php?idProductoProveedor=<?php echo $producto['idProductoProveedor']; ?>&idProveedor=<?php echo $idProveedor; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    No hay productos asociados a este proveedor.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Incluye el pie de página
include_once "partials/pie.php";
?>