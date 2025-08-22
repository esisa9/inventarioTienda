<?php
// Incluye el encabezado y la conexión a la base de datos
require_once "../config/session.php";
$tituloPagina = "Dashboard";
include_once "partials/encabezado.php";
$config = getDB();

// --- Consultas para las Tarjetas de Resumen ---
$totalProductos = 0;
$totalCategorias = 0;
$totalProveedores = 0;
$valorTotalInventario = 0;

try {
    // Total de Productos
    $sentencia = $config->query("SELECT COUNT(*) AS total FROM producto WHERE estadoProducto = 1");
    $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    $totalProductos = $resultado['total'];

    // Total de Categorías
    $sentencia = $config->query("SELECT COUNT(*) AS total FROM categoria WHERE estadoCategoria = 1");
    $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    $totalCategorias = $resultado['total'];

    // Total de Proveedores
    $sentencia = $config->query("SELECT COUNT(*) AS total FROM proveedor WHERE estadoProveedor = 1");
    $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    $totalProveedores = $resultado['total'];

    // Valor Total del Inventario (Suma de stockActual * precioCompra)
    $sentencia = $config->query("
        SELECT SUM(p.stockActual * pp.precioCompra) AS valorTotal
        FROM producto p
        JOIN productoProveedor pp ON p.idProducto = pp.idProducto
        WHERE p.estadoProducto = 1 AND pp.estadoProductoProveedor = 1
    ");
    $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    $valorTotalInventario = $resultado['valorTotal'] ?? 0; // Si no hay productos, el valor es 0

} catch (Exception $e) {
    // Manejo de errores para las consultas de resumen
    error_log("Error al cargar datos de resumen en home.php: " . $e->getMessage());

    echo "<div class='alert alert-danger'>Error al cargar datos de resumen.</div>";
}

// --- Consultas para las Listas de Productos Clave ---
$productosMenosStock = [];
$productosMasSalida = [];

try {
    // Top 10 Productos con Menos Stock
    $sentencia = $config->query("
        SELECT nombreProducto, stockActual 
        FROM producto 
        WHERE estadoProducto = 1 
        ORDER BY stockActual ASC 
        LIMIT 10
    ");
    $productosMenosStock = $sentencia->fetchAll(PDO::FETCH_ASSOC);

    // Top 10 Productos con Más Movimientos de Salida
    $sentencia = $config->query("
        SELECT 
            p.nombreProducto, 
            SUM(k.cantidad) AS totalSalida 
        FROM kardex k
        JOIN productoProveedor pp ON k.idProductoProveedor = pp.idProductoProveedor
        JOIN producto p ON pp.idProducto = p.idProducto
        WHERE k.tipoMovimiento = 'SALIDA'
        GROUP BY p.nombreProducto
        ORDER BY totalSalida DESC
        LIMIT 10
    ");
    $productosMasSalida = $sentencia->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    // Manejo de errores para las consultas de listas
    error_log("Error al cargar listas de productos en home.php: " . $e->getMessage());
    echo "<div class='alert alert-danger'>Error al cargar listas de productos.</div>";
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4 card-title">Panel de Control del Inventario</h2>

    <!-- Sección de Tarjetas de Resumen -->
    <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
        <div class="col">
            <div class="card h-100 shadow text-center bg-primary text-white">
                <div class="card-body">
                    <i class="fas fa-box fa-3x mb-3"></i>
                    <h5 class="card-title">Total Productos</h5>
                    <p class="card-text fs-2"><?php echo htmlspecialchars($totalProductos); ?></p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow text-center bg-success text-white">
                <div class="card-body">
                    <i class="fas fa-tags fa-3x mb-3"></i>
                    <h5 class="card-title">Total Categorías</h5>
                    <p class="card-text fs-2"><?php echo htmlspecialchars($totalCategorias); ?></p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow text-center bg-info text-white">
                <div class="card-body">
                    <i class="fas fa-truck fa-3x mb-3"></i>
                    <h5 class="card-title">Total Proveedores</h5>
                    <p class="card-text fs-2"><?php echo htmlspecialchars($totalProveedores); ?></p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow text-center bg-warning text-white">
                <div class="card-body">
                    <i class="fas fa-dollar-sign fa-3x mb-3"></i>
                    <h5 class="card-title">Valor Total Inventario</h5>
                    <p class="card-text fs-2">$<?php echo number_format($valorTotalInventario, 2, '.', ','); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Listas de Productos Clave -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Top 10 Productos con Menos Stock</h5>
                </div>
                <div class="card-body">
                    <?php if (count($productosMenosStock) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Producto</th>
                                        <th scope="col">Stock Actual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productosMenosStock as $producto): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                                            <td><span class="badge bg-danger"><?php echo htmlspecialchars($producto['stockActual']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            No hay productos con stock registrado o activo.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Top 10 Productos con Más Salida</h5>
                </div>
                <div class="card-body">
                    <?php if (count($productosMasSalida) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Producto</th>
                                        <th scope="col">Total Salida</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productosMasSalida as $producto): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                                            <td><span class="badge bg-success"><?php echo htmlspecialchars($producto['totalSalida']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            No hay movimientos de salida registrados.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Incluye el pie de página
include_once "partials/pie.php";
?>