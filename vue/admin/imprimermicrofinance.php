<?php
require('../fpdf/fpdf.php'); // ajustez le chemin si nécessaire
require_once '../../model/connexion.php';

class PDF extends FPDF {
    function Header() {
        // Titre
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('Liste des Micro-Finances'), 0, 1, 'C');
        $this->Ln(5);

        // Entêtes de colonnes
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(10, 7, 'N°', 1, 0, 'C', true);
        $this->Cell(35, 7, 'Nom', 1, 0, 'C', true);
        $this->Cell(35, 7, 'Responsable', 1, 0, 'C', true);
        $this->Cell(60, 7, 'Email', 1, 0, 'C', true); // élargie
        $this->Cell(25, 7, utf8_decode('Tél.'), 1, 0, 'C', true);
        $this->Cell(40, 7, utf8_decode('Province'), 1, 1, 'C', true);

    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10, utf8_decode('Page ').$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'A4'); // Paysage
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$sql = "SELECT * FROM micro_finances ORDER BY nom ASC";
$stmt = $pdo->query($sql);

$i = 1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(10, 7, $i, 1);
    $pdf->Cell(35, 7, utf8_decode($row['nom']), 1);
    $pdf->Cell(35, 7, utf8_decode($row['responsable']), 1);
    $pdf->Cell(60, 7, utf8_decode($row['email']), 1); // élargie
    $pdf->Cell(25, 7, $row['telephone'], 1);
    $pdf->Cell(40, 7, utf8_decode($row['province']), 1);
    $pdf->Ln();
    
}

$pdf->Output('I', 'liste_micro_finances.pdf');
