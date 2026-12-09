<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE']);
require_once("config.php");

if (file_exists("vendor/autoload.php"))   require_once("vendor/autoload.php");
elseif (file_exists("tcpdf/tcpdf.php"))   require_once("tcpdf/tcpdf.php");
else die("TCPDF manquant.");

$teacher_id = (int)($_GET['teacher_id'] ?? 0);
if (!$teacher_id) die("Enseignant manquant.");

$schedObj   = new Schedule();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];
$allSlots   = $schedObj->getAllSlots();
$grid       = $schedObj->getScheduleByTeacher($teacher_id,$year_id);
$DAYS       = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];

// Infos enseignant
$teachers = $schedObj->getAllTeachers();
$tname = ''; $tshort = '';
foreach ($teachers as $t) {
    if ($t['id']==$teacher_id) { $tname=$t['name']; $tshort=$t['short']; break; }
}

$pdf = new TCPDF('L','mm','A4',true,'UTF-8',false);
$pdf->SetCreator('IGE');
$pdf->SetTitle('Horaire '.$tname);
$pdf->setPrintHeader(false); $pdf->setPrintFooter(false);
$pdf->SetMargins(8,8,8); $pdf->SetAutoPageBreak(false,8);
$pdf->AddPage();

$W=$mL=0; $W=281; $mL=8;

// En-tête
$pdf->SetFillColor(26,26,46); $pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',14);
$pdf->Cell($W,10,'HORAIRE DE '.$tname,0,1,'C',true);
$pdf->SetFont('helvetica','',9); $pdf->SetTextColor(100,100,100);
$pdf->Cell($W,5,'Institut de Goma — '.$activeYear['year'].' — '.date('d/m/Y'),0,1,'C');
$pdf->Ln(3);

$wSlot=28; $wDay=round(($W-$wSlot)/count($DAYS));
$hHead=7; $hRow=14;

// Header
$pdf->SetFillColor(26,26,46); $pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',9);
$pdf->Cell($wSlot,$hHead,'Horaire',1,0,'C',true);
foreach ($DAYS as $d) $pdf->Cell($wDay,$hHead,$d,1,0,'C',true);
$pdf->Ln();

foreach ($allSlots as $slot) {
    $isBreak=(strpos(strtolower($slot['label']??''),'récré')!==false
           ||strpos(strtolower($slot['label']??''),'pause')!==false
           ||strpos(strtolower($slot['label']??''),'déjeuner')!==false);

    $yBefore=$pdf->GetY();
    $pdf->SetFillColor(248,249,250); $pdf->SetTextColor(50,50,50);
    $pdf->SetFont('helvetica','B',7.5);
    $pdf->MultiCell($wSlot,$isBreak?$hRow/2:$hRow,
        ($slot['label']??'')."\n".substr($slot['start_time'],0,5).'–'.substr($slot['end_time'],0,5),
        1,'C',true,0);
    $pdf->SetXY($mL+$wSlot,$yBefore);

    foreach ($DAYS as $day) {
        $cell = $grid[$day][$slot['id']] ?? null;
        $h = $isBreak?$hRow/2:$hRow;
        if ($isBreak) {
            $pdf->SetFillColor(255,243,205); $pdf->SetTextColor(133,100,4);
            $pdf->SetFont('helvetica','I',8);
            $pdf->MultiCell($wDay,$h,$slot['label']??'',1,'C',true,0);
        } elseif ($cell) {
            $pdf->SetFillColor(232,244,255); $pdf->SetTextColor(9,7,136);
            $pdf->SetFont('helvetica','B',7.5);
            $txt = $cell['course_name']."\n".$cell['class_name'].' '.($cell['option_name']??'');
            if ($cell['salle']) $txt.="\n".$cell['salle'];
            $pdf->MultiCell($wDay,$h,$txt,1,'C',true,0);
        } else {
            $pdf->SetFillColor(255,255,255); $pdf->SetTextColor(220,220,220);
            $pdf->MultiCell($wDay,$h,'',1,'C',true,0);
        }
    }
    $pdf->Ln();
}

// ── Total heures réelles (en minutes)
$totalMinutes = 0;
// Indexer les slots par id pour accès rapide
$slotsById = array_column($allSlots, null, 'id');

foreach ($allSlots as $s) {
    // Ignorer les pauses
    $isBreakS = (strpos(strtolower($s['label']??''),'récré') !== false
              || strpos(strtolower($s['label']??''),'pause') !== false
              || strpos(strtolower($s['label']??''),'déjeuner') !== false);
    if ($isBreakS) continue;

    // Durée réelle du créneau en minutes
    $start   = strtotime($s['start_time']);
    $end     = strtotime($s['end_time']);
    $dureeMin= (int)(($end - $start) / 60);

    foreach ($DAYS as $d) {
        if (isset($grid[$d][$s['id']])) {
            $totalMinutes += $dureeMin;
        }
    }
}

// Convertir en heures et minutes
$totalH   = intdiv($totalMinutes, 60);
$totalMin = $totalMinutes % 60;
$totalStr = $totalH . 'h' . ($totalMin > 0 ? str_pad($totalMin,2,'0',STR_PAD_LEFT) : '00') . '/semaine';

$pdf->Ln(4);
$pdf->SetFont('helvetica','B',9); $pdf->SetTextColor(0,0,0);
$pdf->Cell($W, 5, "Charge hebdomadaire : $totalStr ($totalMinutes min)", 0, 1, 'L');
$pdf->SetY($pdf->GetY()+10);
$pdf->SetFont('helvetica','',8); $pdf->SetTextColor(80,80,80);
$pdf->Cell($W/2,4,'Signature de l\'enseignant : ______________________',0,0,'L');
$pdf->Cell($W/2,4,'Cachet de l\'école',0,1,'R');

$pdf->Output('Horaire_'.$tshort.'.pdf','D');
exit();