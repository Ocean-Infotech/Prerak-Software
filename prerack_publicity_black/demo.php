<?php
require('FPDF-master/fpdf.php');

class PDF extends FPDF
{
    // Page header
    function Header()
    {
        $this->SetFont('DejaVuSans', '', 14); // Set DejaVu font with Unicode support
        $this->Cell(200, 10, 'UTF-8 PDF Example', 0, 1, 'C');
    }

    // Page footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}
// Create a new FPDF instance
$pdf = new FPDF();
$pdf->AddPage();

// Add a Unicode font (make sure the font files are in the correct location)
// $pdf->AddFont('DejaVuSans', '', 'DejaVuSans.php');
// $pdf->SetFont('DejaVuSans', '', 12);

// UTF-8 text (no need for utf8_decode)
$pdf->Cell(40, 10, utf8_decode('Price: ₹500')); // UTF-8 rupee symbol
$pdf->Ln();
$pdf->Cell(40, 20, 'Hello World in UTF-8: こんにちは世界'); // Japanese
$pdf->Cell(0, 30, utf8_decode("Hello, UTF-8 world! Привет мир! こんにちは世界！مرحبا بالعالم"), 0, 1);

// Output the PDF
$pdf->Output();
?>