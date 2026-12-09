<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE','Eleve']);
require_once("config.php");

if (file_exists("vendor/autoload.php"))   require_once("vendor/autoload.php");
elseif (file_exists("tcpdf/tcpdf.php"))   require_once("tcpdf/tcpdf.php");
else die("TCPDF manquant. composer require tecnickcom/tcpdf");

require_once __DIR__ . '/vendor/autoload.php';
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
$class_id   = isset($_GET['class_id'])   ? (int)$_GET['class_id']   : 0;
if (!$student_id || !$class_id) die("Paramètres manquants.");

$gradeObj   = new Grade();
$studentObj = new student();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];
$studentInfo= $studentObj->fetchOneById($student_id);
if (!$studentInfo) die("Eleve introuvable.");

$bulletin   = $gradeObj->computeBulletin($student_id,$class_id,$year_id);
$rang       = $gradeObj->getAnnualRank($student_id,$class_id,$year_id);
$rang_p     = [
    1    => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p1']),
    2    => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p2']),
    'e1' => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['exam1']),
    's1' => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p1','p2','exam1']),
    3    => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p3']),
    4    => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p4']),
    'e2' => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['exam2']),
    's2' => $gradeObj->getPeriodRank($student_id,$class_id,$year_id,['p3','p4','exam2']),
];

$rows        = $bulletin['rows'];
$groupes     = $bulletin['groupes'];
$conduct     = $bulletin['conduct'];
$application = $bulletin['application'];
$decision    = $bulletin['decision'];
$cours_ech   = $bulletin['cours_echoues'];

$sum_mp  = $bulletin['global_sum_mp'];
$sum_me  = $bulletin['global_sum_me'];
$sum_ms  = $bulletin['global_sum_ms'];
$sum_gen = $bulletin['global_sum_gen'];
$denom_mp= $bulletin['denom_mp'];
$denom_me= $bulletin['denom_me'];

$tot_p1  = array_sum(array_filter(array_column($rows,'p1'),    fn($v)=>$v!==null));
$tot_p2  = array_sum(array_filter(array_column($rows,'p2'),    fn($v)=>$v!==null));
$tot_e1  = array_sum(array_filter(array_column($rows,'exam1'), fn($v)=>$v!==null));
$tot_ts1 = $bulletin['sem1_total'];
$tot_p3  = array_sum(array_filter(array_column($rows,'p3'),    fn($v)=>$v!==null));
$tot_p4  = array_sum(array_filter(array_column($rows,'p4'),    fn($v)=>$v!==null));
$tot_e2  = array_sum(array_filter(array_column($rows,'exam2'), fn($v)=>$v!==null));
$tot_ts2 = $bulletin['sem2_total'];
$tot_gen = $bulletin['grand_total'];

function pct($n,$d){ return $d>0 ? round($n/$d*100,1).'%' : '-'; }
$pct_p1 = pct($tot_p1,$denom_mp); $pct_p2 = pct($tot_p2,$denom_mp);
$pct_e1 = pct($tot_e1,$denom_me); $pct_s1 = pct($tot_ts1,$bulletin['sem1_max']);
$pct_p3 = pct($tot_p3,$denom_mp); $pct_p4 = pct($tot_p4,$denom_mp);
$pct_e2 = pct($tot_e2,$denom_me); $pct_s2 = pct($tot_ts2,$bulletin['sem2_max']);
$pct_gen= $bulletin['pct_general']!==null ? $bulletin['pct_general'].'%' : '-';

function fv($v){ if($v===null)return '-'; return ($v==(int)$v)?(string)(int)$v:(string)$v; }
function rf($r){ return $r['rank'].'/'.$r['total']; }

// Calcul pourcentage repêchage par matière
// → afficher dans col repêchage le % = points_rep / max_sem × 100
// → si tous les cours échoués passent >= 50%, l'élève passe
foreach($rows as &$row){
    $rep = $row['repechage'];
    if($rep !== null && $row['max_sem'] > 0){
        $row['rep_pct'] = round($rep / $row['max_sem'] * 100, 1);
    } else {
        $row['rep_pct'] = null;
    }
}
unset($row);

$chef = 'Séverin MANYURE BANGA';

// ============================================================
// TCPDF — A4 Portrait
// ============================================================
$pdf = new TCPDF('P','mm','A4',true,'UTF-8',false);
$pdf->SetCreator('IGE');
$pdf->SetTitle('Bulletin '.$studentInfo['fname'].' '.$studentInfo['lname']);
$pdf->setPrintHeader(false); $pdf->setPrintFooter(false);
$pdf->SetMargins(7,7,7); $pdf->SetAutoPageBreak(true,7);
$pdf->AddPage();

$W  = 196; $mL = 7;
$BK = [0,0,0]; $WH=[255,255,255]; $GR=[150,150,150]; $LGR=[235,235,235];

// ============================================================
// HELPER : dessiner une cellule à position absolue
// Evite tout problème de curseur avec les "rowspan"
// ============================================================
function drawCell($pdf,$x,$y,$w,$h,$txt,$fill=false,$bg=null,$border=1,$align='C',$bold=false,$fs=6.5){
    if($bg) $pdf->SetFillColor($bg[0],$bg[1],$bg[2]);
    $pdf->SetFont('helvetica',$bold?'B':'',  $fs);
    $pdf->SetXY($x,$y);
    $pdf->MultiCell($w,$h,$txt,$border,$align,$fill,0,$x,$y);
}

// ============================================================
// EN-TÊTE ENCADRÉE
// ============================================================
$wLogo=25; $wPhoto=22; $wTxt=$W-$wLogo*2-$wPhoto;
$hHdr=28; $yH=7;

// Cadre extérieur global
$pdf->SetDrawColor(0,0,0); $pdf->SetLineWidth(0.5);
$pdf->Rect($mL,$yH,$W,$hHdr);
// Séparateur vertical avant photo
$pdf->Line($mL+$wLogo+$wTxt+$wLogo,$yH,$mL+$wLogo+$wTxt+$wLogo,$yH+$hHdr);

// Logo gauche
if(file_exists('images/logo/logo_black.png'))
    $pdf->Image('images/logo/logo_black.png',$mL+2,$yH+2,$wLogo-2,0,'','','',false,150);

// Texte central
$pdf->SetXY($mL+$wLogo,$yH+1);
$pdf->SetFont('helvetica','B',7.5); $pdf->SetTextColor(0,0,0);
$pdf->MultiCell($wTxt,4,
    "REPUBLIQUE DEMOCRATIQUE DU CONGO\n".
    "MINISTERE DE L'EDUCATION NATIONALE ET NOUVELLE CITOYENNETE\n".
    strtoupper($studentInfo['option']??''),
    0,'C',false,0,$mL+$wLogo,$yH+1);

// Titre bulletin sous texte état
$pdf->SetXY($mL+$wLogo,$yH+15);
$pdf->SetFont('helvetica','B',11);
$pdf->Cell($wTxt,6,'BULLETIN DE L\'INSTITUT DE GOMA',0,0,'C');

// Logo droit
$xLR=$mL+$wLogo+$wTxt;
if(file_exists('images/logo/logo_min_edu_nc.png'))
    $pdf->Image('images/logo/logo_min_edu_nc.png',$xLR+1,$yH+2,$wLogo-2,0,'','','',false,150);

// Photo
$xPh=$xLR+$wLogo;
if(!empty($studentInfo['image'])&&file_exists('images/student/'.$studentInfo['image']))
    $pdf->Image('images/student/'.$studentInfo['image'],$xPh+1,$yH+1,$wPhoto-2,$hHdr-2,'','','',false,150,'',false,false,1);
else{
    $pdf->SetXY($xPh,$yH+11); $pdf->SetFont('helvetica','',6);
    $pdf->Cell($wPhoto,4,'Photo',0,0,'C');
}

// ============================================================
// IDENTITÉ (encadrée)
// ============================================================
$yId=$yH+$hHdr+1; $hId=10;
$pdf->SetLineWidth(0.3);
$pdf->Rect($mL,$yId,$W,$hId);

$nomC=strtoupper($studentInfo['fname'].' '.$studentInfo['lname'].' '.($studentInfo['sname']??''));
$date = DateTime::createFromFormat('d/m/Y', $studentInfo['dob']);
$dob=$date ? $date->format('d/m/Y') : date('d/m/Y', strtotime($studentInfo['dob']));

$pdf->SetXY($mL+2,$yId+1);
$pdf->SetFont('helvetica','B',7.5);
$pdf->Cell(12,4,'ELEVE :',0,0,'L');
$pdf->SetFont('helvetica','B',9);
$pdf->Cell(70,4,$nomC,0,0,'L');
$pdf->SetFont('helvetica','B',7.5);
$pdf->Cell(10,4,'SEXE :',0,0,'L');
$pdf->SetFont('helvetica','',8);
$pdf->Cell(12,4,$studentInfo['sex']??'-',0,0,'L');
$pdf->SetFont('helvetica','B',7.5);
$pdf->Cell(14,4,'CLASSE :',0,0,'L');
$pdf->SetFont('helvetica','',8);
$pdf->Cell(0,4,($studentInfo['class']??'').' '.($studentInfo['options']??''),0,1,'L');

$pdf->SetXY($mL+2,$yId+6);
$pdf->SetFont('helvetica','B',7.5);
$pdf->Cell(12,4,'NE(E) A :',0,0,'L');
$pdf->SetFont('helvetica','',7.5);
$pdf->Cell(70,4,($studentInfo['pob']??'').', LE '.$dob,0,0,'L');
$pdf->SetFont('helvetica','B',7.5);
$pdf->Cell(24,4,'MATRICULE :',0,0,'L');
$pdf->SetFont('helvetica','',7.5);
$pdf->Cell(0,4,$studentInfo['matricule']??'',0,1,'L');

// Bande année
$yAn=$yId+$hId+1;
$pdf->SetFillColor($LGR[0],$LGR[1],$LGR[2]);
$pdf->SetFont('helvetica','B',8); $pdf->SetXY($mL,$yAn);
$pdf->Cell($W,5,'BULLETIN — ANNEE SCOLAIRE '.$activeYear['year'],1,1,'C',true);
$pdf->Ln(1);

// ============================================================
// TABLEAU — largeurs colonnes
// ============================================================
$wP  = 10; $wE = 13; $wT = 13; $wTG = 13; $wR1 = 9; $wR2 = 13;
$wB  = $W - ($wP*4 + $wE*2 + $wT*2 + $wTG + $wR1 + $wR2);
$hH  = 4.5; $hR = 4.0;

// ============================================================
// HEADER — tout en position absolue pour éviter le décalage T.G
// ============================================================
$yH1 = $pdf->GetY();

// Positions X des colonnes
$xB   = $mL;
$xP1  = $xB  + $wB;
$xP2  = $xP1 + $wP;
$xE1  = $xP2 + $wP;
$xT1  = $xE1 + $wE;
$xP3  = $xT1 + $wT;
$xP4  = $xP3 + $wP;
$xE2  = $xP4 + $wP;
$xT2  = $xE2 + $wE;
$xTG  = $xT2 + $wT;   // ← position exacte de T.G
$xR1  = $xTG + $wTG;
$xR2  = $xR1 + $wR1;

// --- Ligne H1 : BRANCHES | SEM1 | SEM2 | T.G | REPECHAGE ---
$pdf->SetFillColor($BK[0],$BK[1],$BK[2]);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',6.5);

// BRANCHES (double hauteur)
$pdf->SetXY($xB,$yH1);
$pdf->MultiCell($wB,$hH*2,'BRANCHES',1,'C',true,0,$xB,$yH1);

// PREMIER SEMESTRE (simple hauteur)
$pdf->SetXY($xP1,$yH1);
$pdf->Cell($wP*2+$wE+$wT,$hH,'PREMIER SEMESTRE',1,0,'C',true);

// SECOND SEMESTRE (simple hauteur) — à la suite
$pdf->Cell($wP*2+$wE+$wT,$hH,'SECOND SEMESTRE',1,0,'C',true);

// T.G (double hauteur, position absolue)
$pdf->SetXY($xTG,$yH1);
$pdf->MultiCell($wTG,$hH*2,'T.G',1,'C',true,0,$xTG,$yH1);

// EXAMEN DE REPECHAGE (simple hauteur ligne 1)
$pdf->SetXY($xR1,$yH1);
$pdf->Cell($wR1+$wR2,$hH,'EXAMEN DE REPECH.',1,0,'C',true);

// --- Ligne H2 : sous-colonnes périodes + % | Sign.Prof sous repêchage ---
$pdf->SetFillColor($GR[0],$GR[1],$GR[2]);
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('helvetica','B',5.5);

$pdf->SetXY($xP1,$yH1+$hH);
$pdf->Cell($wP,$hH,'1ere P',   1,0,'C',true);
$pdf->Cell($wP,$hH,'2eme P',   1,0,'C',true);
$pdf->Cell($wE,$hH,'EXAM',     1,0,'C',true);
$pdf->Cell($wT,$hH,'TOTAL',    1,0,'C',true);
$pdf->Cell($wP,$hH,'3eme P',   1,0,'C',true);
$pdf->Cell($wP,$hH,'4eme P',   1,0,'C',true);
$pdf->Cell($wE,$hH,'EXAM',     1,0,'C',true);
$pdf->Cell($wT,$hH,'TOTAL',    1,0,'C',true);
// Sous-colonnes repêchage : % | Sign. Prof
$pdf->SetXY($xR1,$yH1+$hH);
$pdf->Cell($wR1,$hH,'%',         1,0,'C',true);
$pdf->Cell($wR2,$hH,'Sign. Prof',1,0,'C',true);
// T.G déjà dessiné en double hauteur

// Avancer le curseur après les 2 lignes header
$pdf->SetY($yH1 + $hH*2);

// ============================================================
// FONCTION LIGNE DONNÉES (utilise les X précalculés)
// ============================================================
function drawRow($pdf,$wB,$wP,$wE,$wT,$wTG,$wR1,$wR2,$hR,$bg,$BK,$label,$p1,$p2,$e1,$ts1,$p3,$p4,$e2,$ts2,$tg,$rep_val,$bold_tg=false){
    $pdf->SetFillColor($bg[0],$bg[1],$bg[2]);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('helvetica','',6.5);
    $pdf->Cell($wB,$hR,$label,    1,0,'L',true);
    $pdf->Cell($wP,$hR,$p1,       1,0,'C',true);
    $pdf->Cell($wP,$hR,$p2,       1,0,'C',true);
    $pdf->Cell($wE,$hR,$e1,       1,0,'C',true);
    $pdf->SetFont('helvetica','B',6.5);
    $pdf->Cell($wT,$hR,$ts1,      1,0,'C',true);
    $pdf->SetFont('helvetica','',6.5);
    $pdf->Cell($wP,$hR,$p3,       1,0,'C',true);
    $pdf->Cell($wP,$hR,$p4,       1,0,'C',true);
    $pdf->Cell($wE,$hR,$e2,       1,0,'C',true);
    $pdf->SetFont('helvetica','B',6.5);
    $pdf->Cell($wT,$hR,$ts2,      1,0,'C',true);
    $pdf->Cell($wTG,$hR,$tg,      1,0,'C',true);
    $pdf->SetFont('helvetica','',6.5);
    $pdf->Cell($wR1,$hR,$rep_val, 1,0,'C',true);
    $pdf->Cell($wR2,$hR,'',       1,1,'C',true);
}

// ============================================================
// GROUPES + MATIÈRES
// ============================================================
$rowsByOrdre=[];
foreach($rows as $r) $rowsByOrdre[$r['ordre']][]=$r;
ksort($rowsByOrdre); ksort($groupes);
$alt=false;

foreach($rowsByOrdre as $ordre=>$gRows){
    $grp=$groupes[$ordre];
    // Ligne MAXIMA groupe — valeur fixe d'une seule matière
    $pdf->SetFillColor($BK[0],$BK[1],$BK[2]);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('helvetica','B',6.5);
    $pdf->Cell($wB,$hR,'MAXIMA',       1,0,'L',true);
    $pdf->Cell($wP,$hR,$grp['mp'],     1,0,'C',true);
    $pdf->Cell($wP,$hR,$grp['mp'],     1,0,'C',true);
    $pdf->Cell($wE,$hR,$grp['me'],     1,0,'C',true);
    $pdf->Cell($wT,$hR,$grp['ms'],     1,0,'C',true);
    $pdf->Cell($wP,$hR,$grp['mp'],     1,0,'C',true);
    $pdf->Cell($wP,$hR,$grp['mp'],     1,0,'C',true);
    $pdf->Cell($wE,$hR,$grp['me'],     1,0,'C',true);
    $pdf->Cell($wT,$hR,$grp['ms'],     1,0,'C',true);
    $pdf->Cell($wTG,$hR,$grp['sum_gen'],1,0,'C',true);
    $pdf->SetFillColor(255,255,255); $pdf->SetTextColor(0,0,0);
    $pdf->Cell($wR1+$wR2,$hR,'',       1,1,'C',true);

    // Matières
    foreach($gRows as $row){
        $bg=$alt?$LGR:$WH; $alt=!$alt;
        $mp=$row['max_periode']; $me=$row['max_exam']; $ms=$row['max_sem']; $mg=$row['max_gen'];

        // TG : si repêchage, afficher TG combiné
        $tg_val = $row['tot_gen_rep'] !== null ? fv($row['tot_gen_rep']) : fv($row['tot_gen']);
        // % repêchage
        $rep_str = $row['rep_pct']!==null ? $row['rep_pct'].'%' : '';

        // Couleurs : rouge si échec (<50%), vert si repêchage réussi
        $red=[180,0,0]; $green=[0,120,0]; $black=[0,0,0];

        $clr = function($pts,$max) use($red,$black){
            if($pts===null||$max<=0) return $black;
            return ($pts<$max/2)?$red:$black;
        };

        // Couleur TG
        if($row['tot_gen_rep']!==null && $mg>0){
            $tg_clr = ($row['tot_gen_rep']/$mg*100>=50)?$green:$red;
        } elseif($row['tot_gen']!==null && $mg>0){
            $tg_clr = ($row['tot_gen']<$mg/2)?$red:$black;
        } else { $tg_clr=$black; }

        $pdf->SetFillColor($bg[0],$bg[1],$bg[2]);

        // Nom matière
        $pdf->SetFont('helvetica','',6.5); $pdf->SetTextColor(0,0,0);
        $pdf->Cell($wB,$hR,$row['name'],1,0,'L',true);

        // P1
        $cl=$clr($row['p1'],$mp);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->Cell($wP,$hR,fv($row['p1']),1,0,'C',true);
        // P2
        $cl=$clr($row['p2'],$mp);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->Cell($wP,$hR,fv($row['p2']),1,0,'C',true);
        // EXAM1
        $cl=$clr($row['exam1'],$me);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->Cell($wE,$hR,fv($row['exam1']),1,0,'C',true);
        // TOT SEM1
        $cl=($row['tot_sem1']!==null&&$ms>0&&$row['tot_sem1']<$ms/2)?$red:$black;
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->SetFont('helvetica','B',6.5);
        $pdf->Cell($wT,$hR,fv($row['tot_sem1']),1,0,'C',true);
        // P3
        $cl=$clr($row['p3'],$mp);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->SetFont('helvetica','',6.5);
        $pdf->Cell($wP,$hR,fv($row['p3']),1,0,'C',true);
        // P4
        $cl=$clr($row['p4'],$mp);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->Cell($wP,$hR,fv($row['p4']),1,0,'C',true);
        // EXAM2
        $cl=$clr($row['exam2'],$me);
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->Cell($wE,$hR,fv($row['exam2']),1,0,'C',true);
        // TOT SEM2
        $cl=($row['tot_sem2']!==null&&$ms>0&&$row['tot_sem2']<$ms/2)?$red:$black;
        $pdf->SetTextColor($cl[0],$cl[1],$cl[2]);
        $pdf->SetFont('helvetica','B',6.5);
        $pdf->Cell($wT,$hR,fv($row['tot_sem2']),1,0,'C',true);
        // TG (combiné si repêchage)
        $pdf->SetTextColor($tg_clr[0],$tg_clr[1],$tg_clr[2]);
        $pdf->Cell($wTG,$hR,$tg_val,1,0,'C',true);
        // % repêchage
        $pdf->SetTextColor(0,0,0);
        $pdf->SetFont('helvetica','',6.5);
        if($rep_str!==''){
            $rc=$row['rep_pct']>=50?$green:$red;
            $pdf->SetTextColor($rc[0],$rc[1],$rc[2]);
        }
        $pdf->Cell($wR1,$hR,$rep_str,1,0,'C',true);
        $pdf->SetTextColor(0,0,0);
        $pdf->Cell($wR2,$hR,'',1,1,'C',true);
    }
}

// MAXIMA GÉNÉRAUX
$pdf->SetFillColor($BK[0],$BK[1],$BK[2]); $pdf->SetTextColor(255,255,255);
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR,'MAXIMA GENERAUX',1,0,'L',true);
$pdf->Cell($wP,$hR,$sum_mp,1,0,'C',true); $pdf->Cell($wP,$hR,$sum_mp,1,0,'C',true);
$pdf->Cell($wE,$hR,$sum_me,1,0,'C',true); $pdf->Cell($wT,$hR,$sum_ms,1,0,'C',true);
$pdf->Cell($wP,$hR,$sum_mp,1,0,'C',true); $pdf->Cell($wP,$hR,$sum_mp,1,0,'C',true);
$pdf->Cell($wE,$hR,$sum_me,1,0,'C',true); $pdf->Cell($wT,$hR,$sum_ms,1,0,'C',true);
$pdf->Cell($wTG,$hR,$sum_gen,1,0,'C',true);
$pdf->SetFillColor(255,255,255); $pdf->SetTextColor(0,0,0);
$pdf->Cell($wR1+$wR2,$hR,'',1,1,'C',true);

// TOTAUX
$pdf->SetFont('helvetica','BI',6.5);
$pdf->Cell($wB,$hR,'TOTAUX',1,0,'L');
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wP,$hR,$tot_p1,1,0,'C'); $pdf->Cell($wP,$hR,$tot_p2,1,0,'C');
$pdf->Cell($wE,$hR,$tot_e1,1,0,'C'); $pdf->Cell($wT,$hR,$tot_ts1,1,0,'C');
$pdf->Cell($wP,$hR,$tot_p3,1,0,'C'); $pdf->Cell($wP,$hR,$tot_p4,1,0,'C');
$pdf->Cell($wE,$hR,$tot_e2,1,0,'C'); $pdf->Cell($wT,$hR,$tot_ts2,1,0,'C');
$pdf->Cell($wTG,$hR,$tot_gen,1,0,'C');
$pdf->SetFont('helvetica','B',5.5);
switch($decision){
    case 'PASSE':           $dtxt='Passe (1)'; break;
    case 'REPECHAGE':
    case 'REPECHAGE_COURS': $dtxt='Repéchage(1)'; break;
    default:                $dtxt='Double (1)'; break;
}
$pdf->Cell($wR1+$wR2,$hR,$dtxt,1,1,'C');

// POURCENTAGE
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR,'POURCENTAGE',1,0,'L');
$pdf->SetFont('helvetica','',5.5);
$pdf->Cell($wP,$hR,$pct_p1,1,0,'C'); $pdf->Cell($wP,$hR,$pct_p2,1,0,'C');
$pdf->Cell($wE,$hR,$pct_e1,1,0,'C'); $pdf->Cell($wT,$hR,$pct_s1,1,0,'C');
$pdf->Cell($wP,$hR,$pct_p3,1,0,'C'); $pdf->Cell($wP,$hR,$pct_p4,1,0,'C');
$pdf->Cell($wE,$hR,$pct_e2,1,0,'C'); $pdf->Cell($wT,$hR,$pct_s2,1,0,'C');
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wTG,$hR,$pct_gen,1,0,'C');
$pdf->Cell($wR1+$wR2,$hR,'',1,1,'C');

// PLACE / NBRE D'ÉLÈVE
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR,"Place/Nbre d'eleve",1,0,'L');
$pdf->SetFont('helvetica','',5);
$pdf->Cell($wP,$hR,rf($rang_p[1]),   1,0,'C'); $pdf->Cell($wP,$hR,rf($rang_p[2]),   1,0,'C');
$pdf->Cell($wE,$hR,rf($rang_p['e1']),1,0,'C'); $pdf->Cell($wT,$hR,rf($rang_p['s1']),1,0,'C');
$pdf->Cell($wP,$hR,rf($rang_p[3]),   1,0,'C'); $pdf->Cell($wP,$hR,rf($rang_p[4]),   1,0,'C');
$pdf->Cell($wE,$hR,rf($rang_p['e2']),1,0,'C'); $pdf->Cell($wT,$hR,rf($rang_p['s2']),1,0,'C');
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wTG,$hR,rf($rang),1,0,'C');
$pdf->Cell($wR1+$wR2,$hR,'',1,1,'C');

// APPLICATION (périodes P1|P2|vide|SEM1 | P3|P4|vide|SEM2)
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR,'APPLICATION',          1,0,'L');
$pdf->SetFont('helvetica','B',8);
$pdf->Cell($wP,$hR,$application[1],        1,0,'C');
$pdf->Cell($wP,$hR,$application[2],        1,0,'C');
$pdf->Cell($wE,$hR,'',                     1,0,'C');
$pdf->SetFillColor(230,230,255);
$pdf->Cell($wT,$hR,$application['s1'],     1,0,'C',true); // semestre 1
$pdf->SetFillColor(255,255,255);
$pdf->Cell($wP,$hR,$application[3],        1,0,'C');
$pdf->Cell($wP,$hR,$application[4],        1,0,'C');
$pdf->Cell($wE,$hR,'',                     1,0,'C');
$pdf->SetFillColor(230,230,255);
$pdf->Cell($wT,$hR,$application['s2'],     1,0,'C',true); // semestre 2
$pdf->SetFillColor(255,255,255);
$pdf->Cell($wTG+$wR1+$wR2,$hR,'',         1,1,'C');

// CONDUITE (périodes P1|P2|vide|SEM1_auto | P3|P4|vide|SEM2_auto)
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR,'CONDUITE',                   1,0,'L');
$pdf->SetFont('helvetica','B',8);
$pdf->Cell($wP,$hR,$conduct[1]['conduite'],       1,0,'C');
$pdf->Cell($wP,$hR,$conduct[2]['conduite'],       1,0,'C');
$pdf->Cell($wE,$hR,'',                            1,0,'C');
$pdf->SetFillColor(230,230,255);
$pdf->Cell($wT,$hR,$conduct['s1']['conduite'],    1,0,'C',true); // auto sem1
$pdf->SetFillColor(255,255,255);
$pdf->Cell($wP,$hR,$conduct[3]['conduite'],       1,0,'C');
$pdf->Cell($wP,$hR,$conduct[4]['conduite'],       1,0,'C');
$pdf->Cell($wE,$hR,'',                            1,0,'C');
$pdf->SetFillColor(230,230,255);
$pdf->Cell($wT,$hR,$conduct['s2']['conduite'],    1,0,'C',true); // auto sem2
$pdf->SetFillColor(255,255,255);
$pdf->Cell($wTG+$wR1+$wR2,$hR,'',                1,1,'C');
$qrData =
    "INSTIGO-BULLETIN\n" .
    "ELEVE: " . strtoupper($studentInfo['fname'].' '.$studentInfo['lname'].' '.$studentInfo['sname']) . "\n" .
    "MATRICULE: " . $studentInfo['matricule'] . "\n" .
    "CLASSE: " . $studentInfo['class'].' '.$studentInfo['options'] . "\n" .
    "POURCENTAGE: " . $bulletin['pct_general'] . "%\n" .
    "PLACE: " . $rang['rank'].'/'.$rang['total'] . "\n" .
    "DECISION: L'ELEVE >" . $bulletin['decision'] . "\n" .
    "ANNEE: " . $activeYear['year'];
    $builder = new Builder();

$result = $builder->build(
    writer: new PngWriter(),
    data: $qrData,
    size: 130,
    margin: 5
);
$qrImage = $result->getDataUri();
$tempQr = sys_get_temp_dir() . '/bulletin_qr_' . $student_id . '.png';

file_put_contents(
    $tempQr,
    base64_decode(
        preg_replace('#^data:image/\w+;base64,#i', '', $qrImage)
    )
);

if(file_exists($tempQr)){
    unlink($tempQr);
}
// SIGNATURE
$pdf->SetFont('helvetica','B',6.5);
$pdf->Cell($wB,$hR+2,'SIGNATURE',1,0,'L');
$pdf->Cell($wP*2+$wE+$wT,$hR+2,'',1,0,'C');
$pdf->Cell($wP*2+$wE+$wT,$hR+2,'',1,0,'C');
$pdf->Cell($wTG+$wR1+$wR2,$hR+2,'',1,1,'C');

// ============================================================
// MENTIONS LÉGALES — cochage automatique + codes repêchage
// ============================================================
$pdf->Ln(2);
$pdf->SetFont('helvetica','',6.5);
$codes_str = !empty($cours_ech) ? implode(', ',$cours_ech) : '';

switch($decision){
    case 'PASSE':
        $m1="- L'eleve ne pourra passer dans la classe superieure s'il n'a subi avec succes un examen de repechage en ..............................................................................(1)";
        $m2="- L'eleve passe dans la classe superieure  [X]";
        $m3="- L'eleve double sa classe (1)";
        break;
    case 'REPECHAGE_COURS':
        $m1="- L'eleve ne pourra passer dans la classe superieure s'il n'a subi avec succes un examen de repechage en : ".$codes_str."  [X]";
        $m2="- L'eleve passe dans la classe superieure (1)";
        $m3="- L'eleve double sa classe (1)";
        break;
    case 'REPECHAGE':
        $m1="- L'eleve ne pourra passer dans la classe superieure s'il n'a subi avec succes un examen de repechage en : ".$codes_str."  [X]";
        $m2="- L'eleve passe dans la classe superieure (1)";
        $m3="- L'eleve double sa classe (1)";
        break;
    default:
        $m1="- L'eleve ne pourra passer dans la classe superieure s'il n'a subi avec succes un examen de repechage en ..............................................................................(1)";
        $m2="- L'eleve passe dans la classe superieure (1)";
        $m3="- L'eleve double sa classe  [X]";
        break;
}
$pdf->MultiCell($W,3.8,$m1."\n".$m2."\n".$m3,1,'L',false,1);

// ============================================================
// SIGNATURES
// ============================================================
$pdf->Ln(3);
$w3=$W/3;
$pdf->SetFont('helvetica','',7);
$pdf->Cell($w3,4,"Sceau de l'ecole",0,0,'C');
$pdf->Cell($w3,4,'Fait a Goma, le       /        /'.date('Y'),0,0,'C');
$pdf->Cell($w3,4,"Le Chef d'Etablissement",0,1,'C');
$pdf->Ln(14);
$pdf->Cell($w3,4,"Signature de l'eleve",0,0,'C');
$pdf->Cell($w3,4,'',0,0,'C');


$y = $pdf->GetY() - 8;

// QR exactement au centre
$pdf->Image(
    '@'.$result->getString(),
    92,
    $y,
    22,
    22
);
$pdf->SetFont('helvetica','B',7);
$pdf->Cell($w3,4,$chef,0,1,'C');
$pdf->Ln(2);
$pdf->SetFont('helvetica','I',6);
$pdf->Cell($W/2,3,'(1) Note importante : Le bulletin est sans valeur s\'il est rature ou surcharge',0,0,'L');
$pdf->Cell($W/2,3,'IDG/BL/'.date('Y'),0,1,'R');

$filename='Bulletin_'.($studentInfo['matricule']).'_'.str_replace('/','-',$activeYear['year']).'.pdf';
$pdf->Output($filename,'D');
exit();
