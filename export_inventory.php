<?php
require('fpdf/fpdf.php');
include "db.php";

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Pharmacy Inventory Report',0,1,'C');
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Name',1);
$pdf->Cell(40,10,'Category',1);
$pdf->Cell(30,10,'Quantity',1);
$pdf->Cell(50,10,'Expiry Date',1);
$pdf->Ln();

$data = $conn->query("SELECT * FROM medicines");
$pdf->SetFont('Arial','',12);
while ($row = $data->fetch_assoc()) {
    $pdf->Cell(50,10,$row['name'],1);
    $pdf->Cell(40,10,$row['category'],1);
    $pdf->Cell(30,10,$row['quantity'],1);
    $pdf->Cell(50,10,$row['expiry_date'],1);
    $pdf->Ln();
}
$pdf->Output();
?>
