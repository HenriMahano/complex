<?php
require_once("config.php");
require 'vendor/autoload.php'; // PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$paymentObj = new payment();
$expenseObj = new expense();

$date1 = $_GET['date1'] ?? null;
$date2 = $_GET['date2'] ?? null;

$payments = [];
$expenses = [];
$totalPayments = 0;
$totalExpenses = 0;
$totalsByPaymentMotif = [];
$totalsByExpenseMotif = [];

if ($date1 && $date2) {
    $payments = $paymentObj->getPaymentsReportdater($date1, $date2);
    $expenses = $expenseObj->getExpensesReportByDate($date1, $date2);

    foreach ($payments as $p) {
        $totalPayments += $p['p_amount'];
        $motif = $p['name'] ?? 'Inconnu';
        if (!isset($totalsByPaymentMotif[$motif])) $totalsByPaymentMotif[$motif] = 0;
        $totalsByPaymentMotif[$motif] += $p['p_amount'];
    }

    foreach ($expenses as $e) {
        $totalExpenses += $e['eamount'];
        $motif = $e['expense_motif'] ?? 'Inconnu';
        if (!isset($totalsByExpenseMotif[$motif])) $totalsByExpenseMotif[$motif] = 0;
        $totalsByExpenseMotif[$motif] += $e['eamount'];
    }
}

$balance = $totalPayments - $totalExpenses;
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Rapport Financier");

// --- LOGOS ---
$logoLeft = new Drawing();
$logoLeft->setPath('images/logo/logo_black.png');
$logoLeft->setCoordinates('A1');
$logoLeft->setHeight(60);
$logoLeft->setWorksheet($sheet);

$logoRight = new Drawing();
$logoRight->setPath('images/logo/logo_min_edu_nc.png');
$logoRight->setCoordinates('F1');
$logoRight->setHeight(60);
$logoRight->setWorksheet($sheet);

// --- TITRE ---
$sheet->mergeCells('B1:E1');
$sheet->setCellValue('B1', 'INSTITUT DE GOMA');
$sheet->getStyle('B1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('B1')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B2:E2');
$sheet->setCellValue('B2', "Rapport Financier");
$sheet->getStyle('B2')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('B2')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B3:E3');
$sheet->setCellValue('B3', "Période: $date1 - $date2");
$sheet->getStyle('B3')->getAlignment()->setHorizontal('center');

// Début de ligne des tableaux
$row = 5;

// --- PAIEMENTS ---
$row++;
$sheet->setCellValue("A$row", "PAIEMENTS");
$sheet->getStyle("A$row")->getFont()->setBold(true)->setSize(12);
$row++;

// En-têtes
$sheet->setCellValue("A$row", "Élève");
$sheet->setCellValue("B$row", "Classe");
$sheet->setCellValue("C$row", "Motif");
$sheet->setCellValue("D$row", "Montant");
$sheet->setCellValue("E$row", "Caissier");
$sheet->setCellValue("F$row", "Date");

$sheet->getStyle("A$row:F$row")->getFont()->setBold(true);
$sheet->getStyle("A$row:F$row")->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('D9D9D9');

$row++;
foreach ($payments as $p) {
    $sheet->setCellValue("A$row", $p['fname'].' '.$p['lname']);
    $sheet->setCellValue("B$row", $p['class']);
    $sheet->setCellValue("C$row", $p['name']);
    $sheet->setCellValue("D$row", $p['p_amount']);
    $sheet->setCellValue("E$row", $p['cashier']);
    $sheet->setCellValue("F$row", date('d/m/Y', strtotime($p['payment_date'])));
    $sheet->getStyle("D$row")->getNumberFormat()->setFormatCode('#,##0.00');
    $row++;
}

// Totaux par motif Paiements
if (!empty($totalsByPaymentMotif)) {
    $sheet->setCellValue("A$row", "Totaux par motif:");
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;
    foreach ($totalsByPaymentMotif as $motif => $total) {
        $sheet->setCellValue("A$row", $motif);
        $sheet->setCellValue("D$row", $total);
        $sheet->getStyle("D$row")->getNumberFormat()->setFormatCode('#,##0.00');
        $row++;
    }
    $sheet->setCellValue("A$row", "TOTAL PAIEMENTS");
    $sheet->setCellValue("D$row", $totalPayments);
    $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);
    $sheet->getStyle("D$row")->getNumberFormat()->setFormatCode('#,##0.00');
    $row += 2;
}

// --- DEPENSES ---
$sheet->setCellValue("A$row", "DÉPENSES");
$sheet->getStyle("A$row")->getFont()->setBold(true)->setSize(12);
$row++;

$sheet->setCellValue("A$row", "Motif");
$sheet->setCellValue("B$row", "Description");
$sheet->setCellValue("C$row", "Montant");
$sheet->setCellValue("D$row", "Caissier");
$sheet->setCellValue("E$row", "Date");

$sheet->getStyle("A$row:E$row")->getFont()->setBold(true);
$sheet->getStyle("A$row:E$row")->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('D9D9D9');

$row++;
foreach ($expenses as $e) {
    $sheet->setCellValue("A$row", $e['expense_motif']);
    $sheet->setCellValue("B$row", $e['description']);
    $sheet->setCellValue("C$row", $e['eamount']);
    $sheet->setCellValue("D$row", $e['cashier']);
    $sheet->setCellValue("E$row", date('d/m/Y', strtotime($e['edate'])));
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('#,##0.00');
    $row++;
}

// Totaux par motif Dépenses
if (!empty($totalsByExpenseMotif)) {
    $sheet->setCellValue("A$row", "Totaux par motif:");
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;
    foreach ($totalsByExpenseMotif as $motif => $total) {
        $sheet->setCellValue("A$row", $motif);
        $sheet->setCellValue("C$row", $total);
        $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('#,##0.00');
        $row++;
    }
    $sheet->setCellValue("A$row", "TOTAL DÉPENSES");
    $sheet->setCellValue("C$row", $totalExpenses);
    $sheet->getStyle("A$row:C$row")->getFont()->setBold(true);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('#,##0.00');
    $row += 2;
}

// --- SOLDE GÉNÉRAL ---
$sheet->setCellValue("A$row", "SOLDE GÉNÉRAL");
$sheet->getStyle("A$row")->getFont()->setBold(true)->setSize(12);
$row++;
$sheet->setCellValue("A$row", "Total Paiements");
$sheet->setCellValue("B$row", $totalPayments);
$sheet->getStyle("B$row")->getNumberFormat()->setFormatCode('#,##0.00');

$row++;
$sheet->setCellValue("A$row", "Total Dépenses");
$sheet->setCellValue("B$row", $totalExpenses);
$sheet->getStyle("B$row")->getNumberFormat()->setFormatCode('#,##0.00');

$row++;
$sheet->setCellValue("A$row", "Solde (Paiements - Dépenses)");
$sheet->setCellValue("B$row", $balance);
$sheet->getStyle("B$row")->getNumberFormat()->setFormatCode('#,##0.00');

// Bordures
$lastRow = $sheet->getHighestRow();
$sheet->getStyle("A5:F$lastRow")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// Ajustement largeur colonnes
foreach(range('A','F') as $col){
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Export
$filename = "Rapport_Financier_".date('Ymd_His').".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;