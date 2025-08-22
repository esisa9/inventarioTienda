<?php
// Incluye la librería Fpdf. La ruta debe ser correcta según tu estructura.
require('../libraries/fpdf.php');

// Incluye la configuración de la base de datos.
include_once "../config/config.php";

// Obtiene la conexión a la base de datos.
$config = getDB();

// Consulta los productos con su nombre de categoría.
$sentencia = $config->query("
    SELECT p.idProducto, c.nombreCategoria, p.nombreProducto, p.descripcionProducto, p.stockActual, p.estadoProducto 
    FROM producto p 
    JOIN categoria c ON p.idCategoria = c.idCategoria 
    ORDER BY p.idProducto
");
$productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Crea una nueva instancia de Fpdf.
// 'P' = vertical, 'mm' = milímetros, 'A4' = tamaño de página.
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Configura la fuente y el tamaño del título.
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, utf8_decode('Reporte de Productos - Inventario'), 0, 1, 'C');
$pdf->Ln(10); // Salto de línea.

// Configura la fuente y el tamaño para los encabezados de la tabla.
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Color de fondo gris claro para el encabezado.

// Dibuja los encabezados de la tabla.
// Cell(ancho, alto, texto, borde, salto de linea, alineacion, fondo)
$pdf->Cell(10, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Producto', 1, 0, 'C', true);
$pdf->Cell(35, 8, utf8_decode('Categoría'), 1, 0, 'C', true);
$pdf->Cell(70, 8, utf8_decode('Descripción'), 1, 0, 'C', true);
$pdf->Cell(15, 8, 'Stock', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Estado', 1, 1, 'C', true); // El último '1' indica un salto de línea.

// Configura la fuente y el tamaño para los datos.
$pdf->SetFont('Arial', '', 9);
$pdf->SetFillColor(255, 255, 255); // Color de fondo blanco para las filas de datos.

// Itera sobre los productos y añade cada fila a la tabla.
foreach ($productos as $producto) {
    // Para manejar el texto largo de la descripción sin romper la tabla,
    // se puede usar MultiCell o truncar el texto. Aquí lo truncamos para un ejemplo sencillo.
    $descripcion = strlen($producto['descripcionProducto']) > 50 ? substr($producto['descripcionProducto'], 0, 47) . '...' : $producto['descripcionProducto'];

    // Para manejar texto con acentos y caracteres especiales, usa utf8_decode().
    $estado = $producto['estadoProducto'] ? 'Activo' : 'Inactivo';

    // Dibuja las celdas de datos.
    $pdf->Cell(10, 8, utf8_decode($producto['idProducto']), 1, 0, 'C');
    $pdf->Cell(40, 8, utf8_decode($producto['nombreProducto']), 1, 0, 'L');
    $pdf->Cell(35, 8, utf8_decode($producto['nombreCategoria']), 1, 0, 'L');
    $pdf->Cell(70, 8, utf8_decode($descripcion), 1, 0, 'L');
    $pdf->Cell(15, 8, utf8_decode($producto['stockActual']), 1, 0, 'C');
    $pdf->Cell(20, 8, utf8_decode($estado), 1, 1, 'C'); // El último '1' indica un salto de línea.
}

// Envía el PDF al navegador para su descarga.
// 'D' = descarga forzada con el nombre de archivo especificado.
$pdf->Output('D', 'reporte_productos_' . date('d-m-y') . '.pdf');