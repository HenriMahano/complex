<?php
require 'vendor/autoload.php';
require_once("config.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// Instanciation des objets
$stuObj = new student();
$yearObj = new schoolyear();
$classObj = new classes();
$optionObj = new option();

// Récupérer filtres GET
$year_id = $_GET['year_id'] ?? null;
$class_id = $_GET['class_id'] ?? null;
$option_id = $_GET['option_id'] ?? null;
$sex = $_GET['sex'] ?? null;

// Construire WHERE
$where = ["e.status = 'active'"];
$params = [];
if ($year_id) { $where[] = "e.year_id = ?"; $params[] = $year_id; }
if ($class_id) { $where[] = "e.class_id = ?"; $params[] = $class_id; }
if ($option_id) { $where[] = "o.id = ?"; $params[] = $option_id; }
if ($sex) { $where[] = "s.sex = ?"; $params[] = $sex; }
$whereSQL = "WHERE " . implode(" AND ", $where);

// Récupérer les étudiants
$students = $stuObj->getStudentReport($whereSQL, $params);

// Infos pour entête et statistiques
$activeYear = $yearObj->getActiveYear();
$totalStudents = count($students);
$boys = $girls = 0;
foreach ($students as $s) {
    if ($s['sex'] == 'M') $boys++;
    if ($s['sex'] == 'F') $girls++;
}
$boysPercent = $totalStudents > 0 ? round(($boys / $totalStudents) * 100, 1) : 0;
$girlsPercent = $totalStudents > 0 ? round(($girls / $totalStudents) * 100, 1) : 0;

// Création du fichier Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// ------------------------------------------------------------
// ENTÊTE PROFESSIONNEL AVEC LOGOS
// ------------------------------------------------------------
$sheet->mergeCells('B2:E2'); // Nom de l'école
$sheet->mergeCells('B3:E3'); // Adresse
$sheet->mergeCells('B4:E4'); // Rapport officiel
$sheet->mergeCells('B5:E5'); // Année scolaire
$sheet->mergeCells('B6:E6'); // Date

// Logos
$logoLeft = 'images/logo/logo_black.png';
$logoRight = 'images/logo/logo_min_edu_nc.png';

// Logo gauche
$drawingLeft = new Drawing();
$drawingLeft->setName('Logo Left');
$drawingLeft->setPath($logoLeft);
$drawingLeft->setCoordinates('A2');
$drawingLeft->setHeight(60);
$drawingLeft->setOffsetX(5);
$drawingLeft->setOffsetY(5);
$drawingLeft->setWorksheet($sheet);

// Logo droit
$drawingRight = new Drawing();
$drawingRight->setName('Logo Right');
$drawingRight->setPath($logoRight);
$drawingRight->setCoordinates('F2');
$drawingRight->setHeight(60);
$drawingRight->setOffsetX(5);
$drawingRight->setOffsetY(5);
$drawingRight->setWorksheet($sheet);

// Texte central
$sheet->setCellValue('B2', "INSTITUT DE GOMA");
$sheet->setCellValue('B3', "B.P : 64 GOMA");
$sheet->setCellValue('B4', "RAPPORT OFFICIEL DES ÉLÈVES");
$sheet->setCellValue('B5', "Année scolaire : {$activeYear['year']}");
$sheet->setCellValue('B6', "Date d'impression : ".date('d/m/Y H:i'));

// Styles entête
for ($i=2; $i<=6; $i++) {
    $sheet->getStyle("B{$i}:E{$i}")->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle("B{$i}:E{$i}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("B{$i}:E{$i}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
}

// ------------------------------------------------------------
// TABLEAU ÉTUDIANTS AVEC STYLE PROFESSIONNEL
// ------------------------------------------------------------
$startRow = 8;
$headers = ['Matricule', 'Nom', 'Post-nom', 'Prénom', 'Sexe', 'Classe', 'Option'];
$sheet->fromArray($headers, null, "A{$startRow}");

// Style entêtes
$sheet->getStyle("A{$startRow}:G{$startRow}")->getFont()->setBold(true)->setSize(12);
$sheet->getStyle("A{$startRow}:G{$startRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF4CAF50'); // vert
$sheet->getStyle("A{$startRow}:G{$startRow}")->getFont()->getColor()->setARGB('FFFFFFFF'); // blanc
$sheet->getStyle("A{$startRow}:G{$startRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Données avec alternance de couleur
$row = $startRow + 1;
$fill1 = 'FFFFFFFF';
$fill2 = 'FFF0F0F0';
foreach ($students as $s) {
    $sheet->setCellValue("A{$row}", $s['matricule']);
    $sheet->setCellValue("B{$row}", $s['lname']);
    $sheet->setCellValue("C{$row}", $s['fname']);
    $sheet->setCellValue("D{$row}", $s['sname']);
    $sheet->setCellValue("E{$row}", $s['sex']);
    $sheet->setCellValue("F{$row}", $s['class']);
    $sheet->setCellValue("G{$row}", $s['options']);
    // couleur alternée
    $sheet->getStyle("A{$row}:G{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($row%2==0 ? $fill1 : $fill2);
    $row++;
}

// Bordures
$sheet->getStyle("A{$startRow}:G".($row-1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// Ajuster largeur colonnes
foreach (range('A','G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Filtres automatiques
$sheet->setAutoFilter("A{$startRow}:G{$startRow}");


// TABLEAU RÉSUMÉ STATISTIQUE EN BAS AVEC STYLE
// ------------------------------------------------------------
$row += 2;
$sheet->setCellValue("A{$row}", "Résumé Statistique:");
$sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);

$row++;
$sheet->setCellValue("A{$row}", "Total Élèves");
$sheet->setCellValue("B{$row}", $totalStudents);
$row++;
$sheet->setCellValue("A{$row}", "Garçons");
$sheet->setCellValue("B{$row}", "{$boys} ({$boysPercent}%)");
$row++;
$sheet->setCellValue("A{$row}", "Filles");
$sheet->setCellValue("B{$row}", "{$girls} ({$girlsPercent}%)");

// Bordures tableau résumé
$sheet->getStyle("A".($row-3).":B{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
$sheet->getStyle("A".($row-3).":B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("A".($row-3).":B{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFEEEEEE');

// ------------------------------------------------------------
// FILIGRANE “RAPPORT OFFICIEL”
// ------------------------------------------------------------
$sheet->getHeaderFooter()->setOddHeader('&C&H&K808080&RAPPORT OFFICIEL');

// ------------------------------------------------------------
// EXPORT
// ------------------------------------------------------------
$filename = "rapport_eleves_" . date('Ymd_His') . ".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;