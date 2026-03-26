<?php
require('./vendor/autoload.php');
class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Logo
    /// Image(imagen,x,y,tamaño)
    $this->Image('logo.jpeg',10,8,25);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Movernos a la derecha
    $this->Cell(80);
    // Título
/// Cell(float w [, float h [, string txt [, mixed border [, int ln [, string align [, boolean fill [, mixed link]]]]]] 
/// Cell(cuadro-->> 0,10,texto,borde,posicion,alineacion,relleno)    
// 0 -> sin borde
// por defecto muchas opciones vienen en false    
//$this->Cell(50,10,'Titulo de ejemplo',1,1,'C',true);
    $this->Cell(100,10,'Listado de Libros de la tabla Biblio.dat',1,0,'C');
    // Salto de línea
    $this->Ln(20);

    // 👇 AGREGAR ESTO
    $this->SetFont('Arial','B',10);
    $this->Cell(60,10,'Titulo',1,0,'C');
    $this->Cell(70,10,'Autor',1,0,'C');
    $this->Cell(60,10,'Rubro',1,0,'C');
    $this->Cell(50,10,'Editorial',1,1,'C');
}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Número de página
    $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
}
}
//$archivo=fopen('´biblio.dat','r') or die ("Error de apertura de archivo, consulte con el administrador...");

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage('L','A4');
$pdf->SetFont('Arial','',8);




///
$archivoCSV = 'Biblio.dat';
$delimitador = ","; 

if (($handle = fopen($archivoCSV, "r")) !== false) {
    while (($data = fgetcsv($handle, 0, $delimitador)) !== false) {
        if (count($data) < 11){
            continue;
        }
        $detalle = trim($data[2]);
        $autor = trim($data[4]);
        $rubro = trim($data[5]);
        $editorial = trim($data[6]);

        $pdf->Cell(60,12,substr($detalle,0,30),1,0,'C');
	    $pdf->Cell(70,12,utf8_decode($autor),1,0,'C');
	    $pdf->Cell(60,12,utf8_decode($rubro),1,0,'C');
        $pdf->Cell(50,12,utf8_decode($editorial),1,1,'C');
    }

    fclose($handle);
// indico el nombre de salida del .pdf 
    $pdf->Output('','Biblio.pdf');
    

} else {
    die("No se pudo abrir el archivo CSV.\n");
}
?>


