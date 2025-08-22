<?php
// Define el título de la página y carga los archivos de cabecera y configuración.
require_once "../config/session.php";
$tituloPagina = "Kardex";
include_once "partials/encabezado.php"; 

// Obtiene la conexión a la base de datos.
$config = getDB();

// Variable para almacenar los movimientos del kardex.
$kardex = [];
$buscarNombre = "";
$buscarFecha = "";

// Procesa los términos de búsqueda de forma segura, eliminando espacios y protegiendo contra XSS.
$buscarNombre = htmlspecialchars(trim($_GET['buscarNombre'] ?? ""));
$buscarFecha = htmlspecialchars(trim($_GET['buscarFecha'] ?? ""));

// Construye la consulta SQL base.
$sql = "
    SELECT 
        k.idKardex,
        p.nombreProducto,
        k.tipoMovimiento,
        k.cantidad,
        k.ValorTotal,
        k.fechaMovimiento,
        k.observacion,
        k.estadoKardex
    FROM kardex k
    JOIN productoProveedor pp ON k.idProductoProveedor = pp.idProductoProveedor
    JOIN producto p ON pp.idProducto = p.idProducto
";

// Construye la cláusula WHERE dinámicamente.
$where = [];
$parametros = [];

if (!empty($buscarNombre)) {
    $where[] = "p.nombreProducto LIKE :nombre";
    $parametros[':nombre'] = "%" . $buscarNombre . "%";
}

if (!empty($buscarFecha)) {
    // Compara solo la parte de la fecha de la columna DATETIME.
    $where[] = "DATE(k.fechaMovimiento) = :fecha";
    $parametros[':fecha'] = $buscarFecha;
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Añade la ordenación.
$sql .= " ORDER BY k.fechaMovimiento DESC";

// Prepara y ejecuta la consulta.
$sentencia = $config->prepare($sql);
$sentencia->execute($parametros);
$kardex = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Sección del encabezado y botones de acción -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center w-100">Movimientos de Kardex</h2>
</div>

<div class="d-flex flex-wrap justify-content-between mb-3">
    <div class="mb-2">
        <a href="formularioInsertarKardex.php" class="btn btn-success">Registrar Movimiento</a>
        <a href="listarKardex.php" class="btn btn-secondary">Limpiar Búsqueda</a>
    </div>
    <form class="d-flex" method="get">
        <input class="form-control me-2" type="search" name="buscarNombre" placeholder="Buscar por producto" aria-label="Buscar por producto" value="<?php echo htmlspecialchars($buscarNombre); ?>">
        <input class="form-control me-2" type="date" name="buscarFecha" value="<?php echo htmlspecialchars($buscarFecha); ?>">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<!-- Sección de visualización de los movimientos en una tabla -->
<div class="table-responsive">
    <table class="table table-striped table-hover shadow-sm">
        <thead>
            <tr class="table-dark">
                <th scope="col">#</th>
                <th scope="col">Producto</th>
                <th scope="col">Tipo</th>
                <th scope="col">Cantidad</th>
                <th scope="col">Valor Total</th>
                <th scope="col">Fecha</th>
                <th scope="col">Observación</th>
                <th scope="col">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Verifica si hay movimientos para mostrar.
            if (empty($kardex)): 
            ?>
                <tr>
                    <td colspan="8" class="text-center text-muted fs-5">No se encontraron movimientos.</td>
                </tr>
            <?php 
            else:
                // Itera sobre los movimientos del kardex y los muestra en filas de la tabla.
                foreach ($kardex as $movimiento): 
            ?>
                <tr>
                    <th scope="row"><?php echo htmlspecialchars($movimiento['idKardex']); ?></th>
                    <td><?php echo htmlspecialchars($movimiento['nombreProducto']); ?></td>
                    <td>
                        <?php 
                            if ($movimiento['tipoMovimiento'] === 'ENTRADA') {
                                echo '<span class="badge bg-success">ENTRADA</span>';
                            } else {
                                echo '<span class="badge bg-danger">SALIDA</span>';
                            }
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($movimiento['cantidad']); ?></td>
                    <td><?php echo '$' . number_format($movimiento['ValorTotal'], 2, '.', ','); ?></td>
                    <td><?php echo htmlspecialchars($movimiento['fechaMovimiento']); ?></td>
                    <td><?php echo htmlspecialchars($movimiento['observacion'] ?? ''); ?></td>
                    <td><?php echo $movimiento['estadoKardex'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-danger">Inactivo</span>'; ?></td>
                </tr>
            <?php 
                endforeach; 
            endif;
            ?>
        </tbody>
    </table>
</div>

<?php include_once "partials/pie.php"; ?>