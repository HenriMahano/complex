<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE']);
require_once("config.php");

if (file_exists("vendor/autoload.php"))   require_once("vendor/autoload.php");
elseif (file_exists("tcpdf/tcpdf.php"))   require_once("tcpdf/tcpdf.php");
else die("TCPDF manquant.");

$class_id   = (int)($_GET['class_id'] ?? 0);
if (!$class_id) die("Classe manquante.");

$schedObj   = new Schedule();
$classObj   = new classes();
$yearObj    = new schoolyear();
$gradeObj   = new Grade();

$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];
$allSlots   = $schedObj->getAllSlots();
$allTeachers= $schedObj->getAllTeachers();
$courses    = $gradeObj->getCoursesByClass($class_id);
$grid       = $schedObj->getScheduleByClass($class_id, $year_id);
$DAYS       = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];

// Infos classe
$pdo = (new student())->getConnection();
$st = $pdo->prepare("SELECT c.class, o.options FROM class_tb c LEFT JOIN option_tb o ON o.id=c.option_id WHERE c.id=?");
$st->execute([$class_id]);
$classInfo = $st->fetch(PDO::FETCH_ASSOC) ?: ['class'=>'','options'=>''];

// Couleurs
$COLORS = ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#7b61ff','#fd7e14','#20c997','#e91e8c','#00bcd4'];
$course_color = [];
foreach ($courses as $i => $c) $course_color[$c['id']] = $COLORS[$i % count($COLORS)];

function hexToRgb($hex) {
    $hex = ltrim($hex,'#');
    return [hexdec(substr($hex,0,2)), hexdec(substr($hex,2,2)), hexdec(substr($hex,4,2))];
}

// ── TCPDF
$pdf = new TCPDF('L','mm','A4',true,'UTF-8',false); // Paysage
$pdf->SetCreator('IGE');
$pdf->SetTitle('Horaire '.$classInfo['class'].' '.$classInfo['options']);
$pdf->setPrintHeader(false); $pdf->setPrintFooter(false);
$pdf->SetMargins(8,8,8); $pdf->SetAutoPageBreak(false,8);
$pdf->AddPage();

$W = 281; $mL = 8; // A4 paysage

// ── EN-TÊTE
$pdf->SetFillColor(26,26,46);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',14);
$pdf->Cell($W,10,'GRILLE HORAIRE — '.$classInfo['class'].' '.$classInfo['options'],0,1,'C',true);

$pdf->SetFont('helvetica','',9);
$pdf->SetTextColor(100,100,100);
$pdf->Cell($W,5,'Institut de Goma — Année scolaire : '.$activeYear['year'].' — Imprimé le '.date('d/m/Y'),0,1,'C');
$pdf->Ln(3);

// ── TABLEAU
$nbCols  = count($DAYS);
$wSlot   = 28; // colonne horaire
$wDay    = round(($W - $wSlot) / $nbCols);
$hHead   = 7;
$hRow    = 16;

// Header jours
$pdf->SetFillColor(26,26,46); $pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',9);
$pdf->Cell($wSlot,$hHead,'Horaire',1,0,'C',true);
foreach ($DAYS as $day) $pdf->Cell($wDay,$hHead,$day,1,0,'C',true);
$pdf->Ln();

// Lignes
foreach ($allSlots as $slot) {
    $isBreak = (strpos(strtolower($slot['label']??''),'récré')!==false
             || strpos(strtolower($slot['label']??''),'pause')!==false
             || strpos(strtolower($slot['label']??''),'déjeuner')!==false);

    if ($isBreak) {
        $pdf->SetFillColor(255,243,205); $pdf->SetTextColor(133,100,4);
        $pdf->SetFont('helvetica','I',8);
        $pdf->Cell($wSlot,$hRow/2,
            substr($slot['start_time'],0,5).'–'.substr($slot['end_time'],0,5),
            1,0,'C',true);
        foreach ($DAYS as $d) {
            $pdf->Cell($wDay,$hRow/2,$slot['label']??'',1,0,'C',true);
        }
        $pdf->Ln();
        continue;
    }

    // Colonne horaire
    $pdf->SetFillColor(248,249,250); $pdf->SetTextColor(50,50,50);
    $pdf->SetFont('helvetica','B',7.5);
    $yBefore = $pdf->GetY();
    $pdf->MultiCell($wSlot,$hRow,
        ($slot['label']??'')."\n".substr($slot['start_time'],0,5).'–'.substr($slot['end_time'],0,5),
        1,'C',true,0);
    $pdf->SetXY($mL+$wSlot,$yBefore);

   foreach ($DAYS as $day) {
    $cell = $grid[$day][$slot['id']] ?? null;

    if ($cell) {

        // Trouver la couleur du cours
        $cid_found = null;
        foreach ($courses as $co) {
            if ($co['code'] === $cell['course_code']) {
                $cid_found = $co['id'];
                break;
            }
        }

        $hex = $cid_found ? ($course_color[$cid_found] ?? '#666') : '#666';
        [$r,$g,$b] = hexToRgb($hex);

        // Fond de la cellule
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetFillColor($r,$g,$b);
        $pdf->Rect($x, $y, $wDay, $hRow, 'DF');

        // Nom du cours
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFont('helvetica','B',10);

        $pdf->SetXY($x, $y + 2);
        $pdf->Cell($wDay, 5,
            $cell['course_name'],
            0, 2, 'C', false
        );

        // Enseignant (plus petit)
        $pdf->SetFont('helvetica','',7);

        $pdf->Cell($wDay, 4,
            $cell['teacher_short'],
            0, 0, 'C', false
        );

        // Revenir à la cellule suivante
        $pdf->SetXY($x + $wDay, $y);

    } else {

        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(200,200,200);
        $pdf->SetFont('helvetica','',7);

        $pdf->MultiCell($wDay,$hRow,'',1,'C',true,0);
    }
}
    $pdf->Ln();
}

// ── Total heures réelles par matière pour cette classe
$minutesParCours = []; // [course_code => minutes]
$slotsById = array_column($allSlots, null, 'id');

foreach ($allSlots as $s) {
    $isBreakS = (strpos(strtolower($s['label']??''),'récré') !== false
              || strpos(strtolower($s['label']??''),'pause') !== false
              || strpos(strtolower($s['label']??''),'déjeuner') !== false);
    if ($isBreakS) continue;

    $start    = strtotime($s['start_time']);
    $end      = strtotime($s['end_time']);
    $dureeMin = (int)(($end - $start) / 60);

    foreach ($DAYS as $d) {
        $cell = $grid[$d][$s['id']] ?? null;
        if ($cell) {
            $code = $cell['course_code'];
            $minutesParCours[$code] = ($minutesParCours[$code] ?? 0) + $dureeMin;
        }
    }
}

// Total général
$totalMin = array_sum($minutesParCours);
$totalH   = intdiv($totalMin, 60);
$totalR   = $totalMin % 60;
$totalStr = $totalH.'h'.($totalR>0?str_pad($totalR,2,'0',STR_PAD_LEFT):'00');

// ── Légende avec heures par matière
$pdf->Ln(4);
$pdf->SetFont('helvetica','B',8); $pdf->SetTextColor(0,0,0);
$pdf->Cell($W, 5,
    'Légende — Total cours : '.$totalStr.'/semaine ('.$totalMin.' min)',
    0, 1, 'L');
$pdf->SetFont('helvetica','',8);
$x = $mL; $y = $pdf->GetY();
foreach ($courses as $i => $c) {
    [$r,$g,$b] = hexToRgb($course_color[$c['id']]);
    $mins = $minutesParCours[$c['code']] ?? 0;
    $hc   = intdiv($mins, 60);
    $mc   = $mins % 60;
    $dureeLabel = $mins > 0
        ? ' — '.$hc.'h'.($mc>0?str_pad($mc,2,'0',STR_PAD_LEFT):'00').'/sem'
        : '';
    $pdf->SetFillColor($r,$g,$b); $pdf->SetTextColor(255,255,255);
    $pdf->SetXY($x,$y);
    $pdf->Cell(55, 5, ' '.$c['code'].' — '.$c['name'].$dureeLabel, 0, 0, 'L', true);
    $x += 57;
    if ($x + 55 > $W + $mL) { $x = $mL; $y += 6; }
}

// Signature
$pdf->SetXY($mL, $y + 10);
$pdf->SetFont('helvetica','',8); $pdf->SetTextColor(80,80,80);
$pdf->Cell($W/2,4,'Le Directeur des Études',0,0,'L');
$pdf->Cell($W/2,4,'Le Préfet des Études',0,1,'R');
$pdf->SetY($pdf->GetY()+12);
$pdf->Cell($W/2,4,'___________________________',0,0,'L');
$pdf->Cell($W/2,4,'___________________________',0,1,'R');
$classe = str_replace('/', '-', $classInfo['class']);

$pdf->Output('Horaire_'.$classe.'_'.$classInfo['options'].'.pdf','D');
exit();