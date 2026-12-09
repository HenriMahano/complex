<?php
session_start();
require_once("permission.php");
protectPage(['DE']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");

$stuObj    = new student();
$yearObj   = new schoolyear();
$classObj  = new classes();
$optionObj = new option();

$years      = $yearObj->fetchAll();
$activeYear = $yearObj->getActiveYear();
$classes    = $classObj->fetchClassesByYear($activeYear['id']);
$options    = $optionObj->fetchAll();

$year_id   = $_GET['year_id']   ?? $activeYear['id'];
$class_id  = $_GET['class_id']  ?? '';
$option_id = $_GET['option_id'] ?? '';
$sex       = $_GET['sex']       ?? '';

$where = ["e.status = 'active'"];
$params = [];
if ($year_id)   { $where[] = "e.year_id = ?";  $params[] = $year_id; }
if ($class_id)  { $where[] = "e.class_id = ?"; $params[] = $class_id; }
if ($option_id) { $where[] = "o.id = ?";       $params[] = $option_id; }
if ($sex)       { $where[] = "s.sex = ?";      $params[] = $sex; }

$year_name = $activeYear['year'];
if ($year_id) foreach ($years as $y) if ($y['id'] == $year_id) { $year_name = $y['year']; break; }
if ($class_id) foreach ($classes as $c) if ($c['id'] == $class_id) { $class_name = $c['class']; break; }
if ($option_id) foreach ($options as $o) if ($o['id'] == $option_id) { $option_name = $o['options']; break; }
$sex_name = $sex == 'M' ? 'Masculin' : ($sex == 'F' ? 'Féminin' : '');

$whereSQL = "WHERE " . implode(" AND ", $where);
$students = $stuObj->getStudentReport($whereSQL, $params);
$totalStudents = count($students);
$boys = 0; $girls = 0;
foreach ($students as $s) {
    if ($s['sex'] == 'M') $boys++;
    elseif ($s['sex'] == 'F') $girls++;
}
$boysPercent  = $totalStudents > 0 ? round(($boys / $totalStudents) * 100, 1) : 0;
$girlsPercent = $totalStudents > 0 ? round(($girls / $totalStudents) * 100, 1) : 0;
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --gold:#e8a020; --pink:#b0278a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:24px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }
.header-actions { display:flex; gap:8px; }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s; text-decoration:none;
}
.btn-pro:hover { opacity:.88; }
.btn-export { background:var(--gold); color:#fff; }
.btn-print  { background:var(--green); color:#fff; }

.filter-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:20px 24px;
    margin:0 16px 24px; box-shadow:0 1px 6px rgba(26,39,68,.05);
}
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px; }
.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
select.field-control {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:34px;
}
.btn-filter {
    display:inline-flex; align-items:center; gap:7px;
    padding:10px 20px; border-radius:7px; font-size:13px; font-weight:700;
    background:var(--accent); color:#fff; border:none; cursor:pointer; transition:opacity .15s;
}
.btn-filter:hover { opacity:.88; }
.btn-reset {
    display:inline-flex; align-items:center; gap:7px;
    padding:10px 16px; border-radius:7px; font-size:13px; font-weight:600;
    background:#f0f1f5; color:#444; border:1px solid var(--border);
    text-decoration:none; transition:.15s;
}
.btn-reset:hover { background:#e5e7ef; }

/* KPI */
.kpi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin:0 16px 24px; }
@media(max-width:700px){ .kpi-grid { grid-template-columns:1fr; } }
.kpi-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:18px 20px;
}
.kpi-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--muted); margin-bottom:10px; }
.kpi-value { font-size:26px; font-weight:800; color:var(--navy); letter-spacing:-.5px; }
.kpi-bar-track { height:6px; border-radius:99px; background:#eef0f6; margin-top:10px; overflow:hidden; }
.kpi-bar-fill { height:100%; border-radius:99px; }
.kpi-bar-fill.blue { background:var(--accent); }
.kpi-bar-fill.pink { background:var(--pink); }
.kpi-percent { font-size:12px; color:var(--muted); margin-top:6px; }

.report-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.05); margin:0 16px 32px;
}
.report-letterhead {
    display:flex; align-items:center; justify-content:space-between;
    padding:24px 28px; border-bottom:2px solid var(--navy);
    background: #f8f9fc;
}
.report-letterhead img { height:48px; width:auto; }
.report-letterhead-center { text-align:center; flex:1; padding:0 20px; }
.report-letterhead-center h2 { font-size:20px; font-weight:800; color:var(--navy); margin:0 0 2px; text-transform:uppercase; letter-spacing:1px; }
.report-letterhead-center .sub { font-size:12px; color:var(--muted); margin:0; }
.report-letterhead-center .title { font-size:14px; font-weight:700; color:var(--accent); margin:8px 0 4px; text-transform:uppercase; letter-spacing:.5px; border-top:1px solid var(--border); padding-top:8px; }
.report-letterhead-center .meta { font-size:11px; color:var(--muted); margin:0; }

.filter-summary {
    padding:14px 28px; border-bottom:1px solid var(--border);
    font-size:13px; color:var(--text); background:#f8faff;
}
.filter-summary strong { color:var(--navy); }
.filter-summary .sep { color:var(--border); margin:0 8px; }

.report-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.report-table thead tr { background:var(--navy); }
.report-table thead th { 
    padding:11px 14px; color:#fff; font-size:11px; font-weight:700; 
    text-transform:uppercase; letter-spacing:.5px; text-align:left;
}
.report-table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
.report-table tbody tr:hover { background:#f5f7ff; }
.report-table tbody td { padding:9px 14px; color:var(--text); }
.empty-row { text-align:center; padding:24px; color:var(--muted); }

.badge-sex { display:inline-block; padding:2px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-M { background:#e6f0ff; color:#1a5fd1; }
.badge-F { background:#fce8f3; color:var(--pink); }

.signature-block { 
    padding:30px 28px 32px; 
    display:flex; justify-content:space-between; align-items:flex-end;
    border-top:2px solid var(--border);
    margin-top:10px;
}
.signature-block .left { font-size:12px; color:var(--muted); }
.signature-block .right { text-align:center; min-width:200px; }
.signature-block .right .line { border-top:1px solid var(--text); width:200px; margin:30px auto 4px; }
.signature-block .right .role { color:var(--muted); font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-top:0; }
.signature-block .right .name { font-weight:800; color:var(--navy); font-size:14px; margin-top:4px; }

/* ── STYLES D'IMPRESSION PROFESSIONNELS ── */
@media print {
    .no-print, .page-header, .filter-card, .kpi-grid {
        display: none !important;
    }
    
    ::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    
    footer, .footer, #footer, .app-footer, .main-footer, .site-footer {
        display: none !important;
    }

    body {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    .midde_cont {
        background: #fff !important;
        min-height: auto !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        overflow: visible !important;
    }

    #printArea {
        display: block !important;
        width: 100% !important;
        max-width: auto!important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        overflow: visible !important;
    }

    .report-card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        border-radius: 0 !important;
        background: #fff !important;
        overflow: visible !important;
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
        letter-spacing: 2px !important;
    }

    .report-letterhead-center .title {
        font-size: 16px !important;
        color: #000 !important;
        border-top: 2px solid #000 !important;
        padding-top: 8px !important;
    }

    .report-letterhead-center .meta {
        font-size: 11px !important;
    }

    .filter-summary {
        font-size: 11px !important;
        padding: 10px 20px !important;
        background: #f9f9f9 !important;
        border-bottom: 1px solid #000 !important;
    }

    .report-table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 10px !important;
    }

    .report-table thead {
        display: table-header-group !important;
    }

    .report-table thead tr {
        background: #f2f2f2 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .report-table thead th {
        color: #000 !important;
        font-size: 9px !important;
        padding: 5px 10px !important;
        border: 1px solid #000 !important;
        text-align: left !important;
        background: #f2f2f2 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .report-table tbody td {
        padding: 4px 10px !important;
        font-size: 9px !important;
        border: 1px solid #000 !important;
        text-align: left !important;
    }

    .report-table tbody td:last-child {
        text-align: left !important;
    }

    .report-table tbody tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .badge-sex {
        border: 1px solid #000 !important;
        background: #f2f2f2 !important;
        color: #000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .signature-block {
        border-top: 2px solid #000 !important;
        margin-top: 20px !important;
        padding-top: 20px !important;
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

    .table-responsive {
        overflow: visible !important;
    }
    .footer{
        display: none;
    }

    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    p, h1, h2, h3, h4, h5, td, th {
        orphans: 3 !important;
        widows: 3 !important;
    }
    .badge-sex{
        border:0 !important;
        background:transparent !important;
    }

    .page-break {
        page-break-before: always !important;
        break-before: page !important;
    }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header no-print">
        <div>
            <h1><i class="fa fa-list-alt" style="color:var(--accent);margin-right:10px;"></i>Rapport des élèves</h1>
            <span>Liste filtrée et statistiques</span>
        </div>
        <div class="header-actions">
            <a class="btn-pro btn-export" href="export_students.php?<?= http_build_query($_GET) ?>">
                <i class="fa fa-file-excel-o"></i> Export Excel
            </a>
            <button class="btn-pro btn-print" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    <?php include_once("alerts.php"); ?>

    <!-- Filtre -->
    <div class="filter-card no-print">
        <form method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Année</label>
                        <select name="year_id" class="field-control">
                            <option value="">Année active</option>
                            <?php foreach ($years as $y): ?>
                                <option value="<?= $y['id'] ?>" <?= (($_GET['year_id']??'')==$y['id'])?'selected':'' ?>><?= htmlspecialchars($y['year']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Classe</label>
                        <select name="class_id" class="field-control">
                            <option value="">Toutes</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (($_GET['class_id']??'')==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['class']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Option</label>
                        <select name="option_id" class="field-control">
                            <option value="">Toutes</option>
                            <?php foreach ($options as $o): ?>
                                <option value="<?= $o['id'] ?>" <?= (($_GET['option_id']??'')==$o['id'])?'selected':'' ?>><?= htmlspecialchars($o['options']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Sexe</label>
                        <select name="sex" class="field-control">
                            <option value="">Tous</option>
                            <option value="M" <?= (($_GET['sex']??'')=='M')?'selected':'' ?>>Masculin</option>
                            <option value="F" <?= (($_GET['sex']??'')=='F')?'selected':'' ?>>Féminin</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 d-flex gap-2">
                    <button class="btn-filter"><i class="fa fa-search"></i> Filtrer</button>&nbsp;
                    <a href="student_report.php" class="btn-reset">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>

    <!-- KPI (non imprimables) -->
    <div class="kpi-grid no-print">
        <div class="kpi-card">
            <div class="kpi-label">Total élèves</div>
            <div class="kpi-value"><?= $totalStudents ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Garçons</div>
            <div class="kpi-value"><?= $boys ?></div>
            <div class="kpi-bar-track"><div class="kpi-bar-fill blue" style="width:<?= $boysPercent ?>%;"></div></div>
            <div class="kpi-percent"><?= $boysPercent ?>% du total</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Filles</div>
            <div class="kpi-value"><?= $girls ?></div>
            <div class="kpi-bar-track"><div class="kpi-bar-fill pink" style="width:<?= $girlsPercent ?>%;"></div></div>
            <div class="kpi-percent"><?= $girlsPercent ?>% du total</div>
        </div>
    </div>

    <!-- Report -->
    <div class="report-card" id="printArea">

        <div class="report-letterhead">
            <img src="images/logo/logo_black.png" alt="Logo Institut">
            <div class="report-letterhead-center">
                <h2>Institut de Goma</h2>
                <p class="sub">B.P : 64 GOMA - RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                <div class="title">Rapport officiel des élèves</div>
                <p class="meta">
                    Année scolaire : <?= htmlspecialchars($activeYear['year']) ?>
                    &nbsp;|&nbsp; Date d'impression : <?= date('d/m/Y H:i') ?>
                </p>
            </div>
            <img src="images/logo/logo_min_edu_nc.png" alt="Logo Ministère">
        </div>

        <div class="filter-summary">
            <strong>Filtres appliqués :</strong>
            Année : <strong><?= htmlspecialchars($year_name) ?></strong>
            <span class="sep">|</span>
            Classe : <strong><?= $class_id ? htmlspecialchars($class_name) : 'Toutes' ?></strong>
            <span class="sep">|</span>
            Option : <strong><?= $option_id ? htmlspecialchars($option_name) : 'Toutes' ?></strong>
            <span class="sep">|</span>
            Sexe : <strong><?= $sex ? htmlspecialchars($sex_name) : 'Tous' ?></strong>
        </div>

        <div class="table-responsive" style="overflow:visible !important;">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width:12%;">Matricule</th>
                        <th style="width:18%;">Nom</th>
                        <th style="width:15%;">Post-nom</th>
                        <th style="width:15%;">Prénom</th>
                        <th style="width:8%;">Sexe</th>
                        <th style="width:12%;">Classe</th>
                        <th style="width:20%;">Option</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="7" class="empty-row">Aucun élève trouvé</td></tr>
                    <?php endif; ?>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td style="font-family:'Courier New',monospace;font-size:11px;"><?= htmlspecialchars($s['matricule']) ?></td>
                            <td><strong><?= htmlspecialchars($s['fname']) ?></strong></td>
                            <td><?= htmlspecialchars($s['lname']) ?></td>
                            <td><?= htmlspecialchars($s['sname']) ?></td>
                            <td><span class="badge-sex badge-<?= htmlspecialchars($s['sex']) ?>"><?= $s['sex']=='M'?'Masc.':'Fém.' ?></span></td>
                            <td><?= htmlspecialchars($s['class']) ?></td>
                            <td><?= htmlspecialchars($s['options']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="signature-block">
            <div class="left">
                <strong>Référence :</strong> RAP-<?= date('Ymd') ?>-<?= date('Hi') ?><br>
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
</div>
</div>
<?php include_once("footer.php"); ?>