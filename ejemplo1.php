<?php
// la pueden descargar desde http://fpdf.org/
//require('./fpdf/fpdf.php');

require __DIR__ . '/vendor/autoload.php'; // Este es el autoload de Composer

// use FPDF; // Clase FPDF del paquete setasign/fpdf

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
//$pdf->Cell(40,10,'¡Hola, Mundo!');
$pdf->Cell(40,10,utf8_decode('¡Hola, Mundo!'));
$pdf->Cell(60,10,'Hecho con FPDF.',0,1,'C');

//$pdf->Output();
$pdf->Output('','resumenPDF.pdf');
?>