<?php
require_once "config.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// --- Récupération des filtres ---
$year_id = $_GET['year_id'] ?? null;
$class_id = $_GET['class_id'] ?? null;
$option_id = $_GET['option_id'] ?? null;
$motif_id = $_GET['motif_id'] ?? null;

// --- Instanciation des objets ---
$studentObj = new student();
$feesObj = new schoolfees();
$yearObj = new schoolyear();
$classObj = new classes();
$optionObj = new option();
$paymentObj = new payment();
$motifObj = new motifs();

// --- Année active ---
$activeYear = $yearObj->getActiveYear();

// --- Récupération des paiements ---
$payments = $paymentObj->getPaymentsReport($year_id, $class_id, $option_id, $motif_id);

// --- Calcul des totaux ---
$totals = [];
$grandTotal = 0;
foreach ($payments as $p) {
    $motif = strtoupper($p['name'] ?? 'INCONNU');
    $amount = $p['p_amount'] ?? 0;
    $totals[$motif] = ($totals[$motif] ?? 0) + $amount;
    $grandTotal += $amount;
}

// ----- CREATE SPREADSHEET -----
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('RAPPORT COMPTABILITE');

// ----- LOGOS -----
$logo1 = new Drawing();
$logo1->setName('Logo Institut');
$logo1->setPath('images/logo/logo_black.png');
$logo1->setHeight(80);
$logo1->setCoordinates('A1');
$logo1->setOffsetX(10);
$logo1->setOffsetY(5);
$logo1->setWorksheet($sheet);

$logo2 = new Drawing();
$logo2->setName('Logo Ministère');
$logo2->setPath('images/logo/logo_min_edu_nc.png');
$logo2->setHeight(80);
$logo2->setCoordinates('H1');
$logo2->setOffsetX(10);
$logo2->setOffsetY(5);
$logo2->setWorksheet($sheet);

// ----- ENTÊTE -----
$sheet->mergeCells('B1:G2');
$sheet->setCellValue('B1', 'INSTITUT DE GOMA');
$sheet->getStyle('B1')->getFont()->setBold(true)->setSize(20)->setName('Arial');
$sheet->getStyle('B1')->getAlignment()->setHorizontal('center')->setVertical('center');

$sheet->mergeCells('B3:G3');
$sheet->setCellValue('B3', 'B.P : 64 GOMA');
$sheet->getStyle('B3')->getFont()->setBold(true)->setSize(14)->setName('Arial');
$sheet->getStyle('B3')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B4:G4');
$sheet->setCellValue('B4', 'RAPPORT DE COMPTABILITE');
$sheet->getStyle('B4')->getFont()->setBold(true)->setSize(16)->setName('Arial');
$sheet->getStyle('B4')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B5:G5');
$sheet->setCellValue('B5', 'ANNEE SCOLAIRE : '.strtoupper($activeYear['year']));
$sheet->getStyle('B5')->getFont()->setBold(true)->setSize(14)->setName('Arial');
$sheet->getStyle('B5')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B6:G6');
$sheet->setCellValue('B6', "DATE D'IMPRESSION : ".strtoupper(date('d/m/Y H:i')));
$sheet->getStyle('B6')->getFont()->setBold(true)->setSize(12)->setName('Arial');
$sheet->getStyle('B6')->getAlignment()->setHorizontal('center');

// Ligne de séparation
$sheet->getStyle('A7:H7')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK);

// ----- ENTÊTE TABLEAU -----
$sheet->setCellValue('A8', 'ELEVE');
$sheet->setCellValue('B8', 'CLASSE');
$sheet->setCellValue('C8', 'OPTION');
$sheet->setCellValue('D8', 'MOTIF');
$sheet->setCellValue('E8', 'MONTANT');
$sheet->setCellValue('F8', 'CAISSIER');
$sheet->setCellValue('G8', 'DATE');

$sheet->getStyle('A8:G8')->getFont()->setBold(true)->setSize(12)->setName('Arial');
$sheet->getStyle('A8:G8')->getAlignment()->setHorizontal('center')->setVertical('center');
$sheet->getStyle('A8:G8')->getFill()->setFillType(Fill::FILL_SOLID)
      ->getStartColor()->setARGB('FFB0C4DE');
$sheet->getStyle('A8:G8')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// ----- LARGEURS COLONNES -----
$sheet->getColumnDimension('A')->setWidth(25);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(15);
$sheet->getColumnDimension('D')->setWidth(20);
$sheet->getColumnDimension('E')->setWidth(15);
$sheet->getColumnDimension('F')->setWidth(20);
$sheet->getColumnDimension('G')->setWidth(18);

// ----- DONNEES -----
$row = 9;
foreach ($payments as $p) {
    $sheet->setCellValue('A'.$row, strtoupper($p['fname'].' '.$p['lname']));
    $sheet->setCellValue('B'.$row, strtoupper($p['class']));
    $sheet->setCellValue('C'.$row, strtoupper($p['options']));
    $sheet->setCellValue('D'.$row, strtoupper($p['name']));
    $sheet->setCellValue('E'.$row, $p['p_amount']);
    $sheet->setCellValue('F'.$row, strtoupper($p['cashier']));
    $sheet->setCellValue('G'.$row, date('d/m/Y', strtotime($p['payment_date'])));

    $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
    $row++;
}

// ----- TOTAUX PAR MOTIF -----
$row += 2; // Ligne vide avant totaux
$sheet->setCellValue("A{$row}", "TOTAUX PAR MOTIF :");
$sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);

$row++;
foreach($totals as $motif => $total){
    $sheet->setCellValue("A{$row}", strtoupper($motif));
    $sheet->setCellValue("E{$row}", $total);
    $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
    $sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);
    $row++;
}

// ----- TOTAL GENERAL -----
$row++;
$sheet->setCellValue("A{$row}", "TOTAL GENERAL :");
$sheet->setCellValue("E{$row}", $grandTotal);
$sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);
$sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
$sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// ----- EXPORT -----
$filename = "Rapport_Comptabilité_".date('Ymd_His').".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;