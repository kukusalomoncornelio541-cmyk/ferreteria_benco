<?php
require '../vendor/autoload.php'; // Asegúrate de que FPDF esté instalado
require '../db_config.php';
use FPDF;

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Reporte de Todas las Facturas - Ferreteria BENCO', 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo(), 0, 0, 'C');
    }
}

try {
    $sql = "SELECT v.id_venta, v.fecha_venta, v.total, c.nombre AS cliente 
            FROM ventas v 
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
            WHERE v.fecha_venta IS NOT NULL AND v.fecha_venta != '0000-00-00 00:00:00' 
            ORDER BY v.fecha_venta DESC";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    }
    $stmt->execute();
    $facturas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);

    if (empty($facturas)) {
        $pdf->Cell(0, 10, 'No hay facturas registradas.', 0, 1);
    } else {
        foreach ($facturas as $factura) {
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(0, 8, "Factura ID: {$factura['id_venta']}", 0, 1);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(0, 6, "Fecha: " . date('d/m/Y H:i', strtotime($factura['fecha_venta'])), 0, 1);
            $pdf->Cell(0, 6, "Cliente: " . ($factura['cliente'] ? $factura['cliente'] : 'Anonimo'), 0, 1);
            $pdf->Cell(0, 6, "Total: " . number_format($factura['total'], 2) . " CFA", 0, 1);

            // Detalles de la factura
            $sql = "SELECT dv.cantidad, dv.precio_unitario, p.nombre 
                    FROM detalle_ventas dv 
                    JOIN productos p ON dv.id_producto = p.id_producto 
                    WHERE dv.id_venta = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                throw new Exception("Error en la preparación de la consulta de detalles: " . $conn->error);
            }
            $stmt->bind_param("i", $factura['id_venta']);
            $stmt->execute();
            $detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            $pdf->SetFont('Arial', 'I', 10);
            $pdf->Cell(0, 6, "Productos:", 0, 1);
            if (empty($detalles)) {
                $pdf->Cell(0, 6, "- Sin productos registrados", 0, 1);
            } else {
                foreach ($detalles as $detalle) {
                    $pdf->Cell(0, 6, "- {$detalle['nombre']} ({$detalle['cantidad']} x " . number_format($detalle['precio_unitario'], 2) . " CFA)", 0, 1);
                }
            }
            $pdf->Ln(5);
        }
    }

    $pdf->Output('D', 'todas_las_facturas_' . date('Ymd_His') . '.pdf');
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>