<?php
require_once(__DIR__.'/../../../../vendor/autoload.php');
require 'nrafpdf.php';

$pdf = new NraPdf();
$pdf->AliasNbPages();
$pdf->AddPage();

// print_r($_SESSION);
$rec = json_decode($_SESSION['RECEIPT_PROP'],true);
$pdf->SetFont('','BI',16);
$pdf->SetTextColor(255,0,0);
$pdf->SetXY(160,$pdf->GetY()-5);
$pdf->write(10,"#: ".str_pad($rec['recordno'],8,'0',STR_PAD_LEFT));
$pdf->Ln();
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('','',12);
$w3 = ($pdf->GetPageWidth() - 20)/3;
$pdf->SetX(10);
$pdf->Cell($w3,10,"NRA Recipt Number",0,0,'C');
$pdf->SetX($w3+10);
$pdf->Cell($w3,10,"MOP Recipt Number",0,0,'C');
$pdf->SetX($w3*2+10);
$pdf->Cell($w3,10,"Bill Number",0,0,'C');
$pdf->Ln();
$pdf->SetFont('','I',12);
$pdf->SetX(10);
$pdf->Cell($w3,10,$rec['nrarecnbr'],0,0,'C');
$pdf->SetX($w3+10);
$pdf->Cell($w3,10,$rec['mopref'],0,0,'C');
$pdf->SetX($w3*2+10);
$pdf->Cell($w3,10,$rec['assno'],0,0,'C');


$pdf->Output('I','PaymentReceipt.pdf');