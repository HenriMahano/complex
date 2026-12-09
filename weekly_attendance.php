<?php
session_start();
require_once("permission.php");
protectPage(['DD']);
require_once("config.php");
include_once("head.php");
include_once("nav.php");

$stuObj        = new student();
$classObj      = new classes();
$optionObj     = new option();
$attendanceObj = new Attendance();

$class_id   = $_GET['class_id']   ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date']   ?? '';

$classes = $classObj->getClassesWithOption();
$option  = $optionObj->fetchAllActive();

function getDaysBetween($start, $end) {
    $days = []; $current = strtotime($start); $end = strtotime($end);
    while ($current <= $end) {
        if (date('N', $current) != 7) $days[] = date('Y-m-d', $current);
        $current = strtotime("+1 day", $current);
    }
    return $days;
}

$joursFr = ['Monday'=>'Lun','Tuesday'=>'Mar','Wednesday'=>'Mer','Thursday'=>'Jeu','Friday'=>'Ven','Saturday'=>'Sam','Sunday'=>'Dim'];

$students = []; $days = []; $class_name = ''; $option_name = '';

if ($class_id && $start_date && $end_date) {
    $data = $attendanceObj->getAttendanceByPeriod($class_id, $start_date, $end_date);
    $days = getDaysBetween($start_date, $end_date);
    foreach ($classes as $c) {
        if ($c['id'] == $class_id) {
            $class_name = $c['class'];
            foreach ($option as $o) {
                if ($o['id'] == $c['option_id']) { $option_name = $o['options']; break; }
            }
            break;
        }
    }
    foreach ($data as $row) {
        $id = $row['student_id'];
        if (!isset($students[$id])) {
            $students[$id] = ['matricule'=>$row['matricule'],'name'=>$row['fname'].' '.$row['lname'],'days'=>[]];
        }
        if ($row['attendance_date']) $students[$id]['days'][$row['attendance_date']] = true;
    }
}
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --red:#e03a3a; --gold:#e8a020;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px;
    flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }
.header-actions { display:flex; gap:8px; flex-wrap:wrap; }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s; text-decoration:none;
}
.btn-pro:hover { opacity:.88; }
.btn-print   { background:var(--green); color:#fff; }
.btn-export  { background:var(--gold); color:#fff; }
.btn-absence { background:var(--red); color:#fff; }

/* Filtre card */
.filter-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:20px 24px;
    margin-bottom:24px;
    box-shadow:0 1px 6px rgba(26,39,68,.05);
}
.filter-card-title {
    font-size:12px; font-weight:800; text-transform:uppercase;
    letter-spacing:.6px; color:var(--navy); margin-bottom:16px;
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

/* Attendance table */
.attendance-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.05);
}

.att-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 24px; border-bottom:1px solid var(--border);
    flex-wrap:wrap; gap:8px;
}
.att-header-info h3 { font-size:15px; font-weight:800; color:var(--navy); margin:0 0 3px; }
.att-header-info p  { font-size:12px; color:var(--muted); margin:0; }

.att-table { width:100%; border-collapse:collapse; font-size:12.5px; }
.att-table thead tr { background:var(--navy); }
.att-table thead th { padding:10px 8px; color:#fff; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; text-align:center; border-right:1px solid rgba(255,255,255,.1); }
.att-table thead th:first-child { text-align:left; padding-left:14px; min-width:80px; }
.att-table thead th:nth-child(2) { text-align:left; min-width:140px; }
.att-table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
.att-table tbody tr:hover { background:#f5f7ff; }
.att-table tbody td { padding:9px 8px; color:var(--text); text-align:center; border-right:1px solid var(--border); }
.att-table tbody td:first-child { text-align:left; padding-left:14px; font-family:'Courier New',monospace; font-size:12px; color:var(--muted); }
.att-table tbody td:nth-child(2) { text-align:left; font-weight:600; }

.p-mark { color:var(--accent); font-weight:800; font-size:13px; }
.a-mark { color:var(--red); font-size:13px; }
.total-cell { font-weight:800; color:var(--navy); font-size:12px; }

/* Pied de page impression */
.print-footer { margin-top:48px; text-align:right; font-size:13px; color:var(--text); }
.print-footer b { display:block; margin-top:36px; font-size:14px; }

@media print {
    .no-print, .page-header, .filter-card { display:none !important; }
    .midde_cont { background:#fff !important; }
    #printArea { padding:0 !important; }
    .attendance-card { box-shadow:none !important; border:none !important; }
    .att-table { font-size:8px; }
    .att-table thead tr { background:#1a2744 !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .att-table thead th { padding:5px 4px; }
    .att-table tbody td { padding:4px; }
    @page { size:A4 landscape; margin:8mm; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header no-print">
        <div>
            <h1><i class="fa fa-list-alt" style="color:var(--accent);margin-right:10px;"></i>Présence hebdomadaire</h1>
            <span>Fiche de présence par classe et période</span>
        </div>
        <?php if (!empty($students)): ?>
        <div class="header-actions">
            <a class="btn-pro btn-absence"
               href="absence_report.php?class_id=<?= $_GET['class_id']??'' ?>&start_date=<?= $_GET['start_date']??'' ?>&end_date=<?= $_GET['end_date']??'' ?>">
                <i class="fa fa-user-times"></i> Rapport absences
            </a>
            <a class="btn-pro btn-export"
               href="export_attendance.php?<?= http_build_query($_GET) ?>">
                <i class="fa fa-file-excel-o"></i> Export Excel
            </a>
            <button class="btn-pro btn-print no-print" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="px-3 px-md-4">

        <!-- Filtre -->
        <div class="filter-card no-print">
            <div class="filter-card-title">
                <i class="fa fa-filter" style="margin-right:6px;color:var(--accent);"></i>
                Filtrer la période
            </div>
            <form method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <div style="margin-bottom:16px;">
                            <label class="field-label">Classe</label>
                            <select name="class_id" class="field-control" required>
                                <option value="">— Sélectionner —</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= ($class_id==$c['id'])?'selected':'' ?>>
                                        <?= htmlspecialchars($c['class']) ?> — <?= htmlspecialchars($c['options']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="margin-bottom:16px;">
                            <label class="field-label">Date début</label>
                            <input type="date" name="start_date" class="field-control" value="<?= $start_date ?>" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="margin-bottom:16px;">
                            <label class="field-label">Date fin</label>
                            <input type="date" name="end_date" class="field-control" value="<?= $end_date ?>" required>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end pb-4 gap-2">
                        <button type="submit" class="btn-filter">
                            <i class="fa fa-search"></i> Afficher
                        </button>
                        <a href="weekly_attendance.php" class="btn-reset">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tableau présence -->
        <?php if (!empty($students)): ?>
        <div class="attendance-card" id="printArea">

            <!-- En-tête impression -->
            <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--border);">
                <img src="images/logo/logo_black.png" style="height:48px;width:auto;">
                <div style="text-align:center;">
                    <div style="font-size:16px;font-weight:800;color:var(--navy);text-transform:uppercase;">Institut de Goma</div>
                    <div style="font-size:12px;color:var(--muted);">B.P 64 GOMA</div>
                    <div style="font-size:13px;font-weight:700;color:var(--navy);margin-top:6px;">Liste de présence hebdomadaire</div>
                    <?php if ($class_name): ?>
                        <div style="font-size:12px;color:var(--muted);margin-top:4px;">
                            Classe : <strong><?= htmlspecialchars($class_name) ?></strong> |
                            Option : <strong><?= htmlspecialchars($option_name) ?></strong>
                        </div>
                    <?php endif; ?>
                    <div style="font-size:12px;color:var(--muted);">
                        Période : <?= date('d/m/Y', strtotime($start_date)) ?> — <?= date('d/m/Y', strtotime($end_date)) ?>
                    </div>
                </div>
                <img src="images/logo/logo_min_edu_nc.png" style="height:48px;width:auto;">
            </div>

            <div style="overflow-x:auto;">
                <table class="att-table">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom complet</th>
                            <?php foreach ($days as $d):
                                $dayName = date('l', strtotime($d)); ?>
                                <th><?= $joursFr[$dayName] ?><br><span style="font-weight:400;opacity:.7;"><?= date('d/m', strtotime($d)) ?></span></th>
                            <?php endforeach; ?>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s):
                            $total = 0; ?>
                            <tr>
                                <td><?= htmlspecialchars($s['matricule']) ?></td>
                                <td><?= htmlspecialchars($s['name']) ?></td>
                                <?php foreach ($days as $d): ?>
                                    <td>
                                        <?php if (isset($s['days'][$d])): $total++; ?>
                                            <span class="p-mark">P</span>
                                        <?php else: ?>
                                            <span class="a-mark">A</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="total-cell"><?= $total ?>/<?= count($days) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="print-footer" style="padding:0 24px 28px;">
                Fait à Goma, le <?= date('d/m/Y') ?>
                <b><?= htmlspecialchars($_SESSION['fname'].' '.$_SESSION['lname'].' '.$_SESSION['sname']) ?></b>
                <span style="font-size:12px;color:var(--muted);">Le Directeur de Discipline</span>
            </div>

        </div>
        <?php endif; ?>
    </div>
</div>
</div>
<style>
   @media print {

    html,
    body {
        overflow: hidden !important;
        height: auto !important;
    }

    #printArea {
        overflow: none !important;
    }

    #printArea,
    #printArea * {
        visibility: visible;
    }

    #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
        background: #fff;
    }
    .footer {
        display: none !important;
    }

    @page {
        margin: 10mm;
       size: A4 landscape;
    }

}
</style>

<?php include_once("footer.php"); ?>