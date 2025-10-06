<?php

require 'vendor/autoload.php'; // PhpSpreadsheet
require('fpdf/fpdf.php');      // FPDF
require_once("db-connect.php"); // Conexión a la base de datos
include_once("auth.php");
date_default_timezone_set("America/Bogota");
$type = $_GET['type'] ?? '';

if ($type == 'excel') {
    // Exportar a Excel
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Encabezados con estilo
    $headers = ['Turno', 'Identificación', 'Nombre Completo', 'Agencia', 'Oportunidades', 'Asociado', 'Premio'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($col . '1', $header);
        $sheet->getStyle($col . '1')->getFont()->setBold(true);
        $sheet->getStyle($col . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('085EAC'); // CORPORATIVO
        $sheet->getStyle($col . '1')->getFont()->getColor()->setARGB('FFFFFFFF'); // Blanco
        $sheet->getColumnDimension($col)->setAutoSize(true);
        $col++;
    }

    $query = $conn->query("SELECT t.*, w.draw, w.tipo_asociado, w.premio 
                            FROM `winners` w  
                            INNER JOIN `tickets` t ON w.ticket_id = t.id 
                            ORDER BY ABS(w.`draw`) ASC");
    $rowIndex = 2;

    while ($row = $query->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowIndex, $row['draw']);
        $sheet->setCellValue('B' . $rowIndex, $row['code']);
        $sheet->setCellValue('C' . $rowIndex, $row['name']);
        $sheet->setCellValue('D' . $rowIndex, $row['agencia']);
        $sheet->setCellValue('E' . $rowIndex, $row['oportunidades']);
        $sheet->setCellValue('F' . $rowIndex, $row['tipo_asociado']);
        $sheet->setCellValue('G' . $rowIndex, $row['premio']);

        // Bordes y alineación
        foreach (range('A', 'G') as $c) {
            $sheet->getStyle($c . $rowIndex)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle($c . $rowIndex)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        }

        $rowIndex++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="ganadores.xlsx"');
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
} elseif ($type == 'pdf') {
    // Exportar a PDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Márgenes
    $pdf->SetMargins(10, 15, 10);

    $pdf->Image('logo.png', 10, 10, 15); // (ruta, x, y, ancho)

    // Encabezado: título
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, utf8_decode('Lista Oficial de Ganadores'), 0, 1, 'C');

    // Texto descriptivo
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 8, utf8_decode('Este documento contiene el registro oficial de ganadores del sorteo.'), 0, 1, 'C');

    // Fecha de generación
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, utf8_decode('Fecha de generación: ') . date("d/m/Y H:i"), 0, 1, 'R');
    $pdf->Ln(5);

    // Línea separadora
    $pdf->SetDrawColor(76, 175, 80);
    $pdf->SetLineWidth(0.5);
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
    $pdf->Ln(5);

    // Encabezados de la tabla
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(76, 175, 80); // Verde
    $pdf->SetTextColor(255, 255, 255);  // Blanco

    $pdf->Cell(15, 10, 'Turno', 1, 0, 'C', true);
    $pdf->Cell(30, 10, utf8_decode('Identificación'), 1, 0, 'C', true);
    $pdf->Cell(40, 10, 'Nombre', 1, 0, 'C', true);
    $pdf->Cell(25, 10, 'Agencia', 1, 0, 'C', true);
    $pdf->Cell(30, 10, 'Oportunidades', 1, 0, 'C', true);
    $pdf->Cell(25, 10, 'Asociado', 1, 0, 'C', true);
    $pdf->Cell(25, 10, 'Premio', 1, 1, 'C', true);

    // Datos
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetTextColor(0, 0, 0);
    $query = $conn->query("SELECT t.*, w.draw, w.tipo_asociado, w.premio 
                            FROM `winners` w  
                            INNER JOIN `tickets` t ON w.ticket_id = t.id 
                            ORDER BY ABS(w.`draw`) ASC");

    while ($row = $query->fetch_assoc()) {
        $pdf->Cell(15, 10, $row['draw'], 1, 0, 'C');
        $pdf->Cell(30, 10, utf8_decode($row['code']), 1, 0, 'C');
        $pdf->Cell(40, 10, utf8_decode($row['name']), 1, 0, 'L');
        $pdf->Cell(25, 10, utf8_decode($row['agencia']), 1, 0, 'C');
        $pdf->Cell(30, 10, $row['oportunidades'], 1, 0, 'C');
        $pdf->Cell(25, 10, utf8_decode($row['tipo_asociado']), 1, 0, 'C');
        $pdf->Cell(25, 10, utf8_decode($row['premio']), 1, 1, 'C');
    }

    // Footer minimalista
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->SetTextColor(150, 150, 150);
    $pdf->Cell(0, 10, utf8_decode('Documento generado automáticamente por el sistema de sorteos.'), 0, 0, 'C');

    $pdf->Output('D', 'ganadores.pdf');
    exit;
}
