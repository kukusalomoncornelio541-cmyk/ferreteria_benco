<?php
require '../db_config.php';
require_once '../vendor/tecnickcom/tcpdf/tcpdf.php';

if (!isset($_GET['fecha_inicio']) || !isset($_GET['fecha_fin'])) {
    header('HTTP/1.1 400 Bad Request');
    exit('Fechas no proporcionadas');
}

$fecha_inicio = $_GET['fecha_inicio'];
$fecha_fin = $_GET['fecha_fin'];

try {
    $sql = "SELECT DATE(v.fecha_venta) AS dia, SUM(v.total) AS total_ventas, COUNT(v.id_venta) AS num_ventas 
            FROM ventas v 
            WHERE v.fecha_venta BETWEEN ? AND ? AND v.fecha_venta != '0000-00-00 00:00:00' 
            GROUP BY DATE(v.fecha_venta) 
            ORDER BY dia";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    }
    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $ventas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    exit($e->getMessage());
}

// Crear PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Ferretería BENCO');
$pdf->SetAuthor('Administrador');
$pdf->SetTitle('Reporte de Ventas');
$pdf->SetSubject('Reporte de Ventas Diarias');
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();

// Encabezado
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Ventas - Ferretería BENCO', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, "Período: $fecha_inicio al $fecha_fin", 0, 1, 'C');
$pdf->Ln(10);

// Tabla
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(60, 10, 'Fecha', 1, 0, 'C');
$pdf->Cell(60, 10, 'Total Ventas (CFA)', 1, 0, 'C');
$pdf->Cell(60, 10, 'Número de Ventas', 1, 1, 'C');
$pdf->SetFont('helvetica', '', 12);

$total_general = 0;
$total_ventas = 0;
foreach ($ventas as $venta) {
    $pdf->Cell(60, 10, $venta['dia'], 1, 0, 'C');
    $pdf->Cell(60, 10, number_format($venta['total_ventas'], 2), 1, 0, 'C');
    $pdf->Cell(60, 10, $venta['num_ventas'], 1, 1, 'C');
    $total_general += $venta['total_ventas'];
    $total_ventas += $venta['num_ventas'];
}

// Totales
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(60, 10, 'Total', 1, 0, 'C');
$pdf->Cell(60, 10, number_format($total_general, 2), 1, 0, 'C');
$pdf->Cell(60, 10, $total_ventas, 1, 1, 'C');

// Generar archivo
$pdf->Output('reporte_ventas.pdf', 'D');
?>