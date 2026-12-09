<?php
session_start();
require_once("permission.php");
protectPage(['DE', 'Prefet', 'Admin']);
require_once("config.php");
require_once("session_check.php");
include_once("head.php");

$gradeObj  = new Grade();
$classObj  = new classes();
$optionObj = new option();
$yearObj   = new schoolyear();
$studentObj = new student();

$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear ? $activeYear['id'] : 0;

// ── Filtres ──
$selectedClass  = isset($_GET['class_id'])  ? (int)$_GET['class_id']  : 0;
$selectedOption = isset($_GET['option_id']) ? (int)$_GET['option_id'] : 0;
$selectedDecision = isset($_GET['decision']) ? $_GET['decision']      : 'all';

// ── Récupérer toutes les classes ──
$allClasses = $classObj->fetchAllclasses();
$allOptions = $optionObj->fetchAll();

// ── Récupérer les élèves avec leurs notes ──
$studentsData = [];
$summaryStats = [
    'total' => 0,
    'passe' => 0,
    'double' => 0,
    'repechage' => 0,
    'inconnu' => 0,
    'total_moyenne' => 0,
    'total_eleves_notes' => 0
];

// ── CORRECTION : Supprimer la condition pour toujours exécuter la requête ──
// Maintenant la requête s'exécute même si aucun filtre n'est sélectionné
$query = "
    SELECT DISTINCT s.id, s.fname, s.lname, s.sname, s.matricule, s.sex,
           se.class_id, c.class, o.options
    FROM student_tb s
    JOIN student_enrollment_tb se ON se.student_id = s.id AND se.year_id = ? AND se.status = 'active'
    JOIN class_tb c ON c.id = se.class_id
    LEFT JOIN option_tb o ON o.id = c.option_id
    WHERE 1=1
";

$params = [$year_id];

if ($selectedClass > 0) {
    $query .= " AND se.class_id = ?";
    $params[] = $selectedClass;
}

if ($selectedOption > 0) {
    $query .= " AND c.option_id = ?";
    $params[] = $selectedOption;
}

$query .= " ORDER BY s.lname ASC, s.fname ASC";

$stmt = $studentObj->getConnection()->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ── Calculer les données pour chaque élève ──
foreach ($students as $student) {
    $sid = $student['id'];
    $cid = $student['class_id'];
    
    try {
        $bulletin = $gradeObj->computeBulletin($sid, $cid, $year_id);
        $rang = $gradeObj->getAnnualRank($sid, $cid, $year_id);
        
        $grades = $gradeObj->getGradesByStudent($sid, $cid, $year_id);
        
        $periods = ['p1' => 0, 'p2' => 0, 'exam1' => 0, 'p3' => 0, 'p4' => 0, 'exam2' => 0];
        $periodMax = ['p1' => 0, 'p2' => 0, 'exam1' => 0, 'p3' => 0, 'p4' => 0, 'exam2' => 0];
        $periodCount = ['p1' => 0, 'p2' => 0, 'exam1' => 0, 'p3' => 0, 'p4' => 0, 'exam2' => 0];
        
        foreach ($grades as $courseId => $types) {
            $course = $gradeObj->getCourseById($courseId);
            if (!$course) continue;
            $maxPeriode = (int)$course['max_periode'];
            $maxExamen = $maxPeriode * 2;
            
            foreach ($types as $type => $points) {
                if (isset($periods[$type])) {
                    $periods[$type] += $points;
                    $periodCount[$type]++;
                    if (strpos($type, 'exam') !== false) {
                        $periodMax[$type] += $maxExamen;
                    } else {
                        $periodMax[$type] += $maxPeriode;
                    }
                }
            }
        }
        
        $pctPeriods = [];
        foreach ($periods as $key => $total) {
            $max = $periodMax[$key] ?? 0;
            $pctPeriods[$key] = ($max > 0 && $periodCount[$key] > 0) ? round(($total / $max) * 100, 1) : null;
        }
        
        $avgGeneral = $bulletin['pct_general'] ?? null;
        $decision = $bulletin['decision'] ?? 'INCONNU';
        $coursEchoues = $bulletin['cours_echoues'] ?? [];
        
        $summaryStats['total']++;
        $summaryStats['total_moyenne'] += ($avgGeneral ?? 0);
        if ($avgGeneral !== null) $summaryStats['total_eleves_notes']++;
        
        switch($decision) {
            case 'PASSE':
                $summaryStats['passe']++;
                break;
            case 'DOUBLE':
                $summaryStats['double']++;
                break;
            case 'REPECHAGE':
            case 'REPECHAGE_COURS':
                $summaryStats['repechage']++;
                break;
            default:
                $summaryStats['inconnu']++;
        }
        
        // Appliquer le filtre de décision
        if ($selectedDecision !== 'all') {
            $decisionMap = [
                'passe' => 'PASSE',
                'double' => 'DOUBLE',
                'repechage' => ['REPECHAGE', 'REPECHAGE_COURS']
            ];
            
            if ($selectedDecision === 'repechage') {
                if (!in_array($decision, $decisionMap['repechage'])) continue;
            } else {
                if ($decision !== $decisionMap[$selectedDecision]) continue;
            }
        }
        
        $studentsData[] = [
            'id' => $sid,
            'fname' => $student['fname'],
            'lname' => $student['lname'],
            'sname' => $student['sname'] ?? '',
            'matricule' => $student['matricule'],
            'sex' => $student['sex'],
            'class' => $student['class'] ?? '',
            'options' => $student['options'] ?? '',
            'pct_p1' => $pctPeriods['p1'] ?? null,
            'pct_p2' => $pctPeriods['p2'] ?? null,
            'pct_exam1' => $pctPeriods['exam1'] ?? null,
            'pct_p3' => $pctPeriods['p3'] ?? null,
            'pct_p4' => $pctPeriods['p4'] ?? null,
            'pct_exam2' => $pctPeriods['exam2'] ?? null,
            'avg_general' => $avgGeneral,
            'rank' => $rang['rank'] ?? '-',
            'total_students' => $rang['total'] ?? 0,
            'decision' => $decision,
            'cours_echoues' => $coursEchoues,
            'cours_echoues_count' => count($coursEchoues)
        ];
        
    } catch (Exception $e) {
        continue;
    }
}

$avgGeneralGlobal = $summaryStats['total_eleves_notes'] > 0 
    ? round($summaryStats['total_moyenne'] / $summaryStats['total_eleves_notes'], 1) 
    : 0;

$tauxReussite = $summaryStats['total'] > 0 
    ? round(($summaryStats['passe'] / $summaryStats['total']) * 100, 1) 
    : 0;

// Déterminer le libellé du filtre pour l'impression
$filterLabel = '';
if ($selectedClass > 0) {
    foreach ($allClasses as $c) {
        if ($c['id'] == $selectedClass) {
            $filterLabel = $c['class'] . ' — ' . $c['option_nom'];
            break;
        }
    }
} elseif ($selectedOption > 0) {
    foreach ($allOptions as $o) {
        if ($o['id'] == $selectedOption) {
            $filterLabel = $o['options'];
            break;
        }
    }
}
if (empty($filterLabel)) $filterLabel = 'Tous les élèves';

// Récupérer les noms des classes/options pour l'affichage
$class_name = '';
if ($selectedClass > 0) {
    foreach ($allClasses as $c) {
        if ($c['id'] == $selectedClass) {
            $class_name = $c['class'] . ' — ' . $c['option_nom'];
            break;
        }
    }
}
$option_name = '';
if ($selectedOption > 0) {
    foreach ($allOptions as $o) {
        if ($o['id'] == $selectedOption) {
            $option_name = $o['options'];
            break;
        }
    }
}
?>
<?php include_once("nav.php"); ?>

<style>
/* ── ROOT VARIABLES ── */
:root {
    --primary: #0f172a;
    --primary-light: #1e293b;
    --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    --accent: #2563eb;
    --accent-light: #3b82f6;
    --accent-gradient: linear-gradient(135deg, #2563eb, #7c3aed);
    --gold: #f59e0b;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --surface: #f1f5f9;
    --card: #ffffff;
    --border: #e2e8f0;
    --text: #0f172a;
    --text-muted: #64748b;
    --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 6px 16px rgba(0,0,0,0.04);
    --shadow-lg: 0 4px 24px rgba(15,23,42,0.08);
    --radius: 16px;
    --radius-sm: 10px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── PAGE ── */
.midde_cont {
    background: var(--surface);
    min-height: 100vh;
    padding: 24px 0 60px;
}

/* ── HEADER ── */
.page-header {
    background: var(--primary-gradient);
    border-radius: var(--radius);
    padding: 28px 36px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 8px 32px rgba(15,23,42,0.15);
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(37,99,235,0.08);
    border-radius: 50%;
    pointer-events: none;
}
.page-header::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 200px;
    height: 200px;
    background: rgba(251,191,36,0.05);
    border-radius: 50%;
    pointer-events: none;
}
.page-header-left {
    display: flex;
    align-items: center;
    gap: 18px;
    position: relative;
    z-index: 1;
}
.page-header-icon {
    width: 52px;
    height: 52px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(4px);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #fbbf24;
    border: 1px solid rgba(255,255,255,0.08);
}
.page-header h1 {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin: 0;
    letter-spacing: -0.3px;
}
.page-header .subtitle {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    margin: 2px 0 0;
}
.page-header .year-badge {
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 30px;
    padding: 8px 20px;
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.8);
    backdrop-filter: blur(4px);
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 8px;
}
.year-badge i { color: #fbbf24; }

/* ── STATS ROW ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 16px 18px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    transition: var(--transition);
    text-align: center;
}
.stat-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}
.stat-card .stat-number {
    font-size: 26px;
    font-weight: 900;
    color: var(--text);
    line-height: 1.2;
}
.stat-card .stat-label {
    font-size: 11px;
    color: var(--text-muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 2px;
}
.stat-card .stat-sub {
    font-size: 12px;
    font-weight: 600;
    margin-top: 2px;
}
.stat-card.success .stat-number { color: var(--success); }
.stat-card.danger .stat-number { color: var(--danger); }
.stat-card.warning .stat-number { color: var(--warning); }
.stat-card.primary .stat-number { color: var(--accent); }
.stat-card.gold .stat-number { color: var(--gold); }

/* ── FILTER CARD ── */
.filter-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 24px 28px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    margin-bottom: 24px;
}
.filter-card .filter-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.filter-card .filter-title i { color: var(--accent); }
.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-end;
}
.filter-group {
    flex: 1;
    min-width: 150px;
}
.filter-group label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    display: block;
    margin-bottom: 4px;
}
.filter-group select {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text);
    background: var(--card);
    transition: var(--transition);
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    cursor: pointer;
}
.filter-group select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.filter-group .btn-filter {
    padding: 10px 24px;
    background: var(--accent-gradient);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.filter-group .btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(37,99,235,0.30);
}
.filter-group .btn-reset {
    padding: 10px 20px;
    background: var(--surface);
    color: var(--text-muted);
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.filter-group .btn-reset:hover {
    background: var(--border);
    color: var(--text);
}

/* ── TABLE ── */
.table-container {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
}
.table-header {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    background: #fafbfc;
}
.table-header .table-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
}
.table-header .table-title span {
    color: var(--text-muted);
    font-weight: 400;
}
.table-wrapper {
    overflow-x: auto;
    padding: 0 4px 4px 4px;
}
.table-wrapper table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}
.table-wrapper thead th {
    padding: 10px 12px;
    text-align: center;
    font-weight: 700;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    border-bottom: 2px solid var(--border);
    background: #fafbfc;
    position: sticky;
    top: 0;
    white-space: nowrap;
}
.table-wrapper thead th:first-child { text-align: left; }
.table-wrapper thead th:last-child { text-align: left; }
.table-wrapper tbody td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
    color: var(--text);
    text-align: center;
}
.table-wrapper tbody td:first-child { text-align: left; }
.table-wrapper tbody td:last-child { text-align: left; }
.table-wrapper tbody tr {
    transition: var(--transition);
}
.table-wrapper tbody tr:hover {
    background: #f8fafc;
}
.table-wrapper tbody tr:last-child td {
    border-bottom: none;
}
.student-name {
    font-weight: 600;
    color: var(--text);
    font-size: 12.5px;
}
.student-matricule {
    font-size: 11px;
    color: var(--text-muted);
    font-family: monospace;
}
.badge-decision {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.badge-decision.passe {
    background: #d1fae5;
    color: #065f46;
}
.badge-decision.double {
    background: #fecaca;
    color: #991b1b;
}
.badge-decision.repechage {
    background: #fef3c7;
    color: #92400e;
}
.badge-decision.inconnu {
    background: #f3f4f6;
    color: #6b7280;
}

.badge-score {
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 12px;
}
.badge-score.excellent { background: #d1fae5; color: #065f46; }
.badge-score.bon { background: #dbeafe; color: #1d4ed8; }
.badge-score.moyen { background: #fef3c7; color: #92400e; }
.badge-score.faible { background: #fecaca; color: #991b1b; }

/* ── EMPTY STATE ── */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-state .empty-icon {
    font-size: 56px;
    color: var(--border);
    margin-bottom: 16px;
}
.empty-state h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 8px;
}
.empty-state p {
    font-size: 14px;
    color: var(--text-muted);
}

/* ── BOUTON IMPRESSION ── */
.btn-print {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 12px;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}
.btn-print:hover {
    background: var(--border);
    transform: translateY(-1px);
}
.btn-print i { font-size: 14px; }

/* ── REPORT LETTERHEAD ── */
.report-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    margin-bottom: 24px;
}

.report-letterhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 28px;
    border-bottom: 2px solid var(--navy);
    background: #f8f9fc;
}
.report-letterhead img { height: 48px; width: auto; }
.report-letterhead-center { text-align: center; flex: 1; padding: 0 20px; }
.report-letterhead-center h2 { 
    font-size: 20px; 
    font-weight: 800; 
    color: var(--navy); 
    margin: 0 0 2px; 
    text-transform: uppercase; 
    letter-spacing: 1px; 
}
.report-letterhead-center .sub { 
    font-size: 12px; 
    color: var(--muted); 
    margin: 0; 
}
.report-letterhead-center .title { 
    font-size: 14px; 
    font-weight: 700; 
    color: var(--accent); 
    margin: 8px 0 4px; 
    text-transform: uppercase; 
    letter-spacing: 0.5px; 
    border-top: 1px solid var(--border); 
    padding-top: 8px; 
}
.report-letterhead-center .meta { 
    font-size: 11px; 
    color: var(--muted); 
    margin: 0; 
}

.filter-summary {
    padding: 14px 28px;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
    color: var(--text);
    background: #f8faff;
}
.filter-summary strong { color: var(--navy); }
.filter-summary .sep { color: var(--border); margin: 0 8px; }

/* ── SIGNATURE ── */
.signature-block {
    padding: 30px 28px 32px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    border-top: 2px solid var(--border);
    margin-top: 10px;
}
.signature-block .left { font-size: 12px; color: var(--muted); }
.signature-block .right { text-align: center; min-width: 200px; }
.signature-block .right .line { 
    border-top: 1px solid var(--text); 
    width: 200px; 
    margin: 30px auto 4px; 
}
.signature-block .right .role { 
    color: var(--muted); 
    font-size: 11px; 
    font-weight: 600; 
    text-transform: uppercase; 
    letter-spacing: 0.5px; 
    margin-top: 0; 
}
.signature-block .right .name { 
    font-weight: 800; 
    color: var(--navy); 
    font-size: 14px; 
    margin-top: 4px; 
}

/* ── IMPRESSION ── */
@media print {
    .no-print, .page-header, .stats-row, .filter-card, .btn-print {
        display: none !important;
    }
    
    body {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .midde_cont {
        background: #fff !important;
        padding: 0 !important;
    }
    
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .report-card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
    }
    
    .report-letterhead {
        padding: 15px 20px !important;
        border-bottom: 3px solid #000 !important;
        background: #fff !important;
    }
    
    .report-letterhead img {
        height: 55px !important;
    }
    
    .report-letterhead-center h2 {
        font-size: 22px !important;
        color: #000 !important;
    }
    
    .report-letterhead-center .title {
        font-size: 16px !important;
        color: #000 !important;
        border-top: 2px solid #000 !important;
    }
    
    .filter-summary {
        font-size: 11px !important;
        padding: 10px 20px !important;
        background: #f9f9f9 !important;
        border-bottom: 1px solid #000 !important;
    }
    
    .table-wrapper table {
        font-size: 10px !important;
    }
    
    .table-wrapper thead th {
        background: #f2f2f2 !important;
        color: #000 !important;
        border: 1px solid #000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .table-wrapper tbody td {
        padding: 4px 10px !important;
        font-size: 9px !important;
        border: 1px solid #000 !important;
    }
    
    .table-wrapper tbody tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }
    
    .badge-decision, .badge-score {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .signature-block {
        border-top: 2px solid #000 !important;
        padding: 20px 28px 25px !important;
    }
    
    .signature-block .right .line {
        border-top: 1px solid #000 !important;
    }
    
    .signature-block .right .role {
        color: #555 !important;
    }
    
    .signature-block .right .name {
        color: #000 !important;
    }
    
    .signature-block .left {
        color: #555 !important;
    }
    
    footer, .footer, #footer {
        display: none !important;
    }
    
    @page {
        size: A4 portrait;
        margin: 10mm;
    }
}
</style>

<div class="midde_cont">
<div class="container-fluid" style="padding:0 24px;">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header no-print">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-bar-chart"></i>
            </div>
            <div>
                <h1>Rapport de Réussite</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Année scolaire <strong><?= htmlspecialchars($activeYear['year'] ?? 'En cours') ?></strong>
                    &bull; <span id="studentCount"><?= count($studentsData) ?></span> élève<?= count($studentsData) > 1 ? 's' : '' ?>
                </div>
            </div>
        </div>
        <div class="year-badge no-print">
            <i class="fa fa-check-circle"></i>
            <?= $activeYear ? htmlspecialchars($activeYear['year']) : 'Aucune année active' ?>
        </div>
    </div>

    <!-- ═══════ STATS ═══════ -->
    <div class="stats-row no-print">
        <div class="stat-card">
            <div class="stat-number"><?= $summaryStats['total'] ?></div>
            <div class="stat-label">Total élèves</div>
        </div>
        <div class="stat-card success">
            <div class="stat-number"><?= $summaryStats['passe'] ?></div>
            <div class="stat-label">Réussite</div>
            <div class="stat-sub" style="color:var(--success);"><?= $summaryStats['total'] > 0 ? round(($summaryStats['passe'] / $summaryStats['total']) * 100, 1) : 0 ?>%</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-number"><?= $summaryStats['repechage'] ?></div>
            <div class="stat-label">Repêchage</div>
            <div class="stat-sub" style="color:var(--warning);"><?= $summaryStats['total'] > 0 ? round(($summaryStats['repechage'] / $summaryStats['total']) * 100, 1) : 0 ?>%</div>
        </div>
        <div class="stat-card danger">
            <div class="stat-number"><?= $summaryStats['double'] ?></div>
            <div class="stat-label">Double</div>
            <div class="stat-sub" style="color:var(--danger);"><?= $summaryStats['total'] > 0 ? round(($summaryStats['double'] / $summaryStats['total']) * 100, 1) : 0 ?>%</div>
        </div>
        <div class="stat-card primary">
            <div class="stat-number"><?= $avgGeneralGlobal ?>%</div>
            <div class="stat-label">Moyenne générale</div>
            <div class="stat-sub" style="color:var(--accent);"><?= $summaryStats['total_eleves_notes'] ?> élèves notés</div>
        </div>
        <div class="stat-card gold">
            <div class="stat-number"><?= $tauxReussite ?>%</div>
            <div class="stat-label">Taux de réussite</div>
            <div class="stat-sub" style="color:var(--gold);"><?= $summaryStats['passe'] ?> / <?= $summaryStats['total'] ?></div>
        </div>
    </div>

    <!-- ═══════ FILTRES ═══════ -->
    <div class="filter-card no-print">
        <div class="filter-title">
            <i class="fa fa-sliders-h"></i> Filtrer le rapport
        </div>
        <form method="GET" action="" class="filter-row">
            <div class="filter-group">
                <label><i class="fa fa-graduation-cap"></i> Classe</label>
                <select name="class_id" onchange="this.form.submit()">
                    <option value="0">— Toutes les classes —</option>
                    <?php foreach ($allClasses as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selectedClass == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['class'] . ' — ' . $c['option_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fa fa-tags"></i> Option</label>
                <select name="option_id" onchange="this.form.submit()">
                    <option value="0">— Toutes les options —</option>
                    <?php foreach ($allOptions as $o): ?>
                        <option value="<?= $o['id'] ?>" <?= $selectedOption == $o['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($o['options']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fa fa-filter"></i> Décision</label>
                <select name="decision" onchange="this.form.submit()">
                    <option value="all" <?= $selectedDecision === 'all' ? 'selected' : '' ?>>— Toutes —</option>
                    <option value="passe" <?= $selectedDecision === 'passe' ? 'selected' : '' ?>>Admis</option>
                    <option value="repechage" <?= $selectedDecision === 'repechage' ? 'selected' : '' ?>>Repêchage</option>
                    <option value="double" <?= $selectedDecision === 'double' ? 'selected' : '' ?>>Double</option>
                </select>
            </div>
            <div class="filter-group" style="flex:0 0 auto;display:flex;gap:8px;">
                <button type="submit" class="btn-filter">
                    <i class="fa fa-search"></i> Filtrer
                </button>
                <a href="marks_report" class="btn-reset">
                    <i class="fa fa-undo"></i> Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- ═══════ RAPPORT ═══════ -->
    <div class="report-card" id="printArea">

        <!-- ═══ EN-TÊTE OFFICIEL ═══ -->
        <div class="report-letterhead">
            <img src="images/logo/logo_black.png" alt="Logo Institut">
            <div class="report-letterhead-center">
                <h2>Institut de Goma</h2>
                <p class="sub">B.P : 64 GOMA - RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                <div class="title">Rapport officiel de réussite</div>
                <p class="meta">
                    Année scolaire : <?= htmlspecialchars($activeYear['year']) ?>
                    &nbsp;|&nbsp; Date d'impression : <?= date('d/m/Y H:i') ?>
                </p>
            </div>
            <img src="images/logo/logo_min_edu_nc.png" alt="Logo Ministère">
        </div>

        <!-- ═══ FILTRES APPLIQUÉS ═══ -->
        <div class="filter-summary">
            <strong>Filtres appliqués :</strong>
            <?php if ($selectedClass > 0): ?>
                Classe : <strong><?= htmlspecialchars($class_name) ?></strong>
                <span class="sep">|</span>
            <?php endif; ?>
            <?php if ($selectedOption > 0): ?>
                Option : <strong><?= htmlspecialchars($option_name) ?></strong>
                <span class="sep">|</span>
            <?php endif; ?>
            Décision : <strong>
                <?php
                if ($selectedDecision === 'passe') echo 'Admis';
                elseif ($selectedDecision === 'repechage') echo 'Repêchage';
                elseif ($selectedDecision === 'double') echo 'Double';
                else echo 'Toutes';
                ?>
            </strong>
            <span class="sep">|</span>
            Total élèves : <strong><?= count($studentsData) ?></strong>
            <span class="sep">|</span>
            Taux de réussite : <strong><?= $tauxReussite ?>%</strong>
        </div>

        <!-- ═══ TABLEAU ═══ -->
        <div class="table-wrapper">
            <?php if (empty($studentsData)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fa fa-inbox"></i></div>
                    <h3>Aucun élève trouvé</h3>
                    <p>Aucun élève ne correspond aux critères de recherche sélectionnés.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th style="text-align:left;min-width:150px;">Élève</th>
                            <th style="min-width:80px;">Matricule</th>
                            <th>P1</th>
                            <th>P2</th>
                            <th>Exam1</th>
                            <th>P3</th>
                            <th>P4</th>
                            <th>Exam2</th>
                            <th>Moy. Gén.</th>
                            <th>Rang</th>
                            <th>Décision</th>
                            <th style="text-align:left;">Cours échoués</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($studentsData as $s): 
                            $avgColor = 'faible';
                            if ($s['avg_general'] !== null) {
                                if ($s['avg_general'] >= 75) $avgColor = 'excellent';
                                elseif ($s['avg_general'] >= 60) $avgColor = 'bon';
                                elseif ($s['avg_general'] >= 50) $avgColor = 'moyen';
                            }
                            
                            $decisionClass = 'inconnu';
                            if ($s['decision'] === 'PASSE') $decisionClass = 'passe';
                            elseif ($s['decision'] === 'DOUBLE') $decisionClass = 'double';
                            elseif (in_array($s['decision'], ['REPECHAGE', 'REPECHAGE_COURS'])) $decisionClass = 'repechage';
                        ?>
                            <tr>
                                <td style="text-align:left;">
                                    <div class="student-name">
                                        <?= htmlspecialchars(strtoupper($s['lname']) . ' ' . ucfirst($s['fname'])) ?>
                                    </div>
                                    <div style="font-size:10px;color:var(--text-muted);">
                                        <?= htmlspecialchars($s['class'] . ' ' . $s['options']) ?>
                                    </div>
                                </td>
                                <td class="student-matricule"><?= htmlspecialchars($s['matricule']) ?></td>
                                <td><?= $s['pct_p1'] !== null ? $s['pct_p1'] . '%' : '-' ?></td>
                                <td><?= $s['pct_p2'] !== null ? $s['pct_p2'] . '%' : '-' ?></td>
                                <td><?= $s['pct_exam1'] !== null ? $s['pct_exam1'] . '%' : '-' ?></td>
                                <td><?= $s['pct_p3'] !== null ? $s['pct_p3'] . '%' : '-' ?></td>
                                <td><?= $s['pct_p4'] !== null ? $s['pct_p4'] . '%' : '-' ?></td>
                                <td><?= $s['pct_exam2'] !== null ? $s['pct_exam2'] . '%' : '-' ?></td>
                                <td>
                                    <?php if ($s['avg_general'] !== null): ?>
                                        <span class="badge-score <?= $avgColor ?>">
                                            <?= $s['avg_general'] ?>%
                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($s['rank'] !== '-' && $s['total_students'] > 0): ?>
                                        <span style="font-weight:700;color:var(--text);">
                                            <?= $s['rank'] ?>/<?= $s['total_students'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge-decision <?= $decisionClass ?>">
                                        <?php
                                        if ($s['decision'] === 'PASSE') echo 'Admis';
                                        elseif ($s['decision'] === 'DOUBLE') echo 'Double';
                                        elseif (in_array($s['decision'], ['REPECHAGE', 'REPECHAGE_COURS'])) echo 'Repêchage';
                                        else echo 'Inconnu';
                                        ?>
                                    </span>
                                </td>
                                <td style="text-align:left;font-size:11px;color:var(--text-muted);">
                                    <?php if ($s['cours_echoues_count'] > 0): ?>
                                        <span style="color:var(--danger);font-weight:600;">
                                            <?= implode(', ', array_slice($s['cours_echoues'], 0, 3)) ?>
                                            <?= $s['cours_echoues_count'] > 3 ? '…' : '' ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--success);">✓ Aucun</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- ═══ SIGNATURE ═══ -->
        <div class="signature-block">
            <div class="left">
                <strong>Référence :</strong> MARKS-<?= date('Ymd') ?>-<?= date('Hi') ?><br>
                <span style="font-size:10px;color:var(--muted);">Document généré automatiquement</span>
            </div>
            <div class="right">
                <div style="font-size:10px;color:var(--muted);margin-top:2px;">Fait à Goma, le <?= date('d/m/Y') ?></div><br>
                <div class="line"></div>
               <div class="name"><?= htmlspecialchars($_SESSION['fname'].' '.$_SESSION['lname'].' '.$_SESSION['sname']) ?></div>
                <div class="role">Le Directeur des Études</div>
            </div>
        </div>

    </div>

    <!-- ═══ BOUTON IMPRIMER ═══ -->
    <div style="text-align:center;margin:20px 0 40px;" class="no-print">
        <button onclick="window.print()" class="btn-print" style="padding:12px 32px;font-size:14px;background:var(--accent);color:#fff;border:none;border-radius:8px;">
            <i class="fa fa-print"></i> Imprimer le rapport
        </button>
    </div>

</div>
</div>

<script>
// ── Animation du compteur ──
document.addEventListener('DOMContentLoaded', function() {
    const countEl = document.getElementById('studentCount');
    if (countEl) {
        const target = parseInt(countEl.textContent);
        let current = 0;
        const step = Math.max(1, Math.floor(target / 30));
        const interval = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(interval);
            }
            countEl.textContent = current;
        }, 20);
    }
});
</script>

<?php include_once("footer.php"); ?>