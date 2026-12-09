<?php
require_once "config.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// --- Récupération des filtres ---
$class_id   = $_GET['class_id'] ?? null;
$start_date = $_GET['start_date'] ?? null;
$end_date   = $_GET['end_date'] ?? null;

// --- Objets ---
$attendanceObj = new Attendance();
$classObj = new classes();
$optionObj = new option();

// --- Récupération données ---
$classes = $classObj->getClassesWithOption();
$options = $optionObj->fetchAllActive();

// Nom classe/option
$class = '';
$option_name = '';
foreach ($classes as $c) {
    if ($c['id'] == $class_id) {
        $class_name = $c['class'];
        foreach ($options as $o) {
            if ($o['id'] == $c['option_id']) {
                $option_name = $o['options'];
                break;
            }
        }
        break;
    }
}

// Fonction pour générer jours (sans dimanche)
function getDaysBetween($start, $end) {
    $days = [];
    $current = strtotime($start);
    $end = strtotime($end);
    while ($current <= $end) {
        if (date('N', $current) != 7) { // skip Sunday
            $days[] = date('Y-m-d', $current);
        }
        $current = strtotime("+1 day", $current);
    }
    return $days;
}

$days = getDaysBetween($start_date, $end_date);
$studentsData = $attendanceObj->getAttendanceByPeriod($class_id, $start_date, $end_date);

// Organiser élèves
$students = [];
foreach ($studentsData as $row) {
    $id = $row['student_id'];
    if (!isset($students[$id])) {
        $students[$id] = [
            'matricule' => $row['matricule'],
            'name' => strtoupper($row['fname'].' '.$row['lname'].' '.$row['sname']),
            'days' => []
        ];
    }
    if ($row['attendance_date']) {
        $students[$id]['days'][$row['attendance_date']] = true;
    }
}

// ----- CREATE SPREADSHEET -----
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Présence Hebdomadaire');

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
$sheet->setCellValue('B4', 'LISTE DE PRESENCE HEBDOMADAIRE');
$sheet->getStyle('B4')->getFont()->setBold(true)->setSize(16)->setName('Arial');
$sheet->getStyle('B4')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B5:G5');
$sheet->setCellValue('B5', "CLASSE : $class_name | OPTION : $option_name");
$sheet->getStyle('B5')->getFont()->setBold(true)->setSize(14)->setName('Arial');
$sheet->getStyle('B5')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('B6:G6');
$sheet->setCellValue('B6', "PERIODE : ".date('d/m/Y', strtotime($start_date))." - ".date('d/m/Y', strtotime($end_date)));
$sheet->getStyle('B6')->getFont()->setBold(true)->setSize(12)->setName('Arial');
$sheet->getStyle('B6')->getAlignment()->setHorizontal('center');

// Ligne de séparation
$sheet->getStyle('A7:H7')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK);

// ----- ENTÊTE TABLEAU -----
$sheet->setCellValue('A8', 'MATRICULE');
$sheet->setCellValue('B8', 'NOM COMPLET');

$col = 'C';
foreach ($days as $d) {
    $dayName = ['Monday'=>'Lun','Tuesday'=>'Mar','Wednesday'=>'Mer','Thursday'=>'Jeu','Friday'=>'Ven','Saturday'=>'Sam','Sunday'=>'Dim'][date('l', strtotime($d))];
    $sheet->setCellValue($col.'8', date('d/m', strtotime($d))." ($dayName)");
    $col++;
}
$sheet->setCellValue($col.'8', 'TOTAL');

$sheet->getStyle('A8:'.$col.'8')->getFont()->setBold(true)->setSize(12)->setName('Arial');
$sheet->getStyle('A8:'.$col.'8')->getAlignment()->setHorizontal('center')->setVertical('center');
$sheet->getStyle('A8:'.$col.'8')->getFill()->setFillType(Fill::FILL_SOLID)
      ->getStartColor()->setARGB('FFB0C4DE');
$sheet->getStyle('A8:'.$col.'8')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// ----- LARGEURS COLONNES -----
$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(30);
for ($c='C'; $c<$col; $c++) {
    $sheet->getColumnDimension($c)->setWidth(10);
}

// ----- DONNEES -----
$row = 9;
foreach ($students as $s) {
    $sheet->setCellValue('A'.$row, $s['matricule']);
    $sheet->setCellValue('B'.$row, $s['name']);
    $total = 0;
    $c = 'C';
    foreach ($days as $d) {
        if(isset($s['days'][$d])){
            $sheet->setCellValue($c.$row, '✔');
            $total++;
        } else {
            $sheet->setCellValue($c.$row, '✖');
        }
        $sheet->getStyle($c.$row)->getAlignment()->setHorizontal('center');
        $c++;
    }
    $sheet->setCellValue($c.$row, $total.'/'.count($days));
    $sheet->getStyle($c.$row)->getAlignment()->setHorizontal('center');
    $sheet->getStyle("A{$row}:$c{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $row++;
}

// ----- EXPORT -----
$filename = "Presence_Hebdomadaire_".date('Ymd_His').".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;