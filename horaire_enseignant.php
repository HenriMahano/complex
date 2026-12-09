<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE']);
require_once("session_check.php");
require_once("config.php");

include_once("head.php");

$schedObj   = new Schedule();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];

$teachers   = $schedObj->getAllTeachers();
$DAYS       = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
$allSlots   = $schedObj->getAllSlots();

$sel_teacher = isset($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : 0;
$grid        = $sel_teacher ? $schedObj->getScheduleByTeacher($sel_teacher,$year_id) : [];

$teacher_name = '';
foreach ($teachers as $t) {
    if ($t['id'] == $sel_teacher) {
        $teacher_name = $t['name'];
        break;
    }
}

$workload = $schedObj->getTeacherWorkload($year_id);

include_once("nav.php");
include_once("alerts.php");
?>
<style>
:root {
    --primary: #4f46e5;
    --primary-light: #818cf8;
    --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    --bg: #f1f5f9;
    --card: #ffffff;
    --border: #e2e8f0;
    --text: #0f172a;
    --text-muted: #64748b;
    --shadow: 0 4px 24px rgba(0,0,0,0.06);
    --shadow-lg: 0 8px 40px rgba(79,70,229,0.15);
    --radius: 16px;
    --radius-sm: 10px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.midde_cont {
    background: var(--bg);
    min-height: 100vh;
    padding: 24px 0 60px;
}

/* ── HEADER ── */
.page-header {
    background: var(--primary-gradient);
    border-radius: var(--radius);
    padding: 28px 36px;
    margin: 0 16px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: var(--shadow-lg);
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
    background: rgba(255,255,255,0.06);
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
    background: rgba(255,255,255,0.04);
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

/* ── CARTES ── */
.sidebar-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 24px;
    margin-bottom: 20px;
    border: 1px solid var(--border);
    transition: var(--transition);
}
.sidebar-card:hover {
    box-shadow: var(--shadow-lg);
}
.sidebar-card .card-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.sidebar-card .card-title i { color: var(--primary); }

.sidebar-card select {
    width: 100%;
    padding: 11px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 14px;
    color: var(--text);
    background: #fff;
    transition: var(--transition);
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
}
.sidebar-card select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(79,70,229,0.10);
}

/* ── BOUTONS ── */
.btn-pro {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    width: 100%;
    justify-content: center;
}
.btn-pro:hover { transform: translateY(-2px); }
.btn-pdf {
    background: #dc2626;
    color: #fff;
    box-shadow: 0 4px 16px rgba(220,38,38,0.25);
    margin-top: 12px;
}
.btn-pdf:hover {
    background: #b91c1c;
    box-shadow: 0 8px 30px rgba(220,38,38,0.35);
    color: #fff;
}
.btn-pdf i { font-size: 16px; }

/* ── WORKLOAD ── */
.workload-item {
    margin-bottom: 14px;
}
.workload-item:last-child { margin-bottom: 0; }
.workload-item .wl-header {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: var(--text);
}
.workload-item .wl-header strong {
    color: var(--primary);
    font-weight: 700;
}
.workload-bar {
    height: 6px;
    background: #f1f5f9;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 4px;
}
.workload-fill {
    height: 100%;
    border-radius: 4px;
    background: var(--primary-gradient);
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── GRID ── */
.grid-wrapper {
    background: var(--card);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
}
.grid-wrapper .teacher-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--border);
}
.grid-wrapper .teacher-name {
    font-weight: 700;
    color: var(--text);
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.grid-wrapper .teacher-name i {
    color: var(--primary);
    font-size: 22px;
}
.grid-wrapper .teacher-stats {
    font-size: 13px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 20px;
}
.grid-wrapper .teacher-stats span {
    display: flex;
    align-items: center;
    gap: 4px;
}
.grid-wrapper .teacher-stats strong {
    color: var(--text);
    font-size: 15px;
}
.grid-wrapper .teacher-stats .stat-label {
    font-weight: 400;
    font-size: 11px;
    color: var(--text-muted);
}

/* ── TABLEAU ── */
.schedule-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    border-radius: var(--radius-sm);
    overflow: hidden;
}
.schedule-table thead {
    background: #0f172a;
}
.schedule-table thead th {
    color: #fff;
    font-weight: 600;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 10px;
    text-align: center;
}
.schedule-table tbody td {
    border: 1px solid #eef2f6;
    padding: 8px 10px;
    vertical-align: middle;
    text-align: center;
    min-width: 110px;
    background: #fff;
    transition: var(--transition);
}
.schedule-table tbody tr:hover td {
    background: #fafbff;
}

.slot-label-cell {
    background: #f8fafc !important;
    font-weight: 600;
    color: var(--text);
    font-size: 12px;
    min-width: 80px;
    padding: 8px 12px;
}
.slot-label-cell small {
    display: block;
    color: #94a3b8;
    font-weight: 400;
    font-size: 9px;
    margin-top: 2px;
}

.cell-course {
    border-radius: 8px;
    padding: 6px 10px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: #4338ca;
    font-weight: 700;
    font-size: 12px;
    line-height: 1.4;
    border-left: 4px solid var(--primary);
}
.cell-course .class-info {
    font-size: 10px;
    color: #64748b;
    font-weight: 400;
    margin-top: 2px;
}
.cell-course .room-info {
    font-size: 10px;
    color: var(--primary);
    font-weight: 600;
}

.cell-break {
    background: #fef9e7;
    color: #b45309;
    font-style: italic;
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 8px;
}
.cell-break i { margin-right: 4px; }

.empty-message {
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: var(--radius);
    padding: 60px 20px;
    text-align: center;
    color: #64748b;
}
.empty-message i {
    font-size: 48px;
    color: #cbd5e1;
    display: block;
    margin-bottom: 16px;
}
.empty-message h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}

/* ── RESPONSIVE ── */
@media (max-width: 992px) {
    .page-header { padding: 20px; margin: 0 8px 20px; flex-direction: column; align-items: stretch; }
    .page-header .year-badge { align-self: flex-start; }
}
@media (max-width: 768px) {
    .page-header h1 { font-size: 18px; }
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    .grid-wrapper { padding: 16px; }
    .grid-wrapper .teacher-header { flex-direction: column; align-items: flex-start; gap: 8px; }
    .schedule-table td, .schedule-table th { min-width: 60px; font-size: 10px; padding: 4px 6px; }
    .slot-label-cell { font-size: 10px; min-width: 60px; }
    .cell-course { font-size: 10px; }
    .cell-course .class-info { font-size: 8px; }
    .sidebar-card { padding: 16px; }
}
@media (max-width: 480px) {
    .schedule-table td, .schedule-table th { min-width: 50px; font-size: 8px; padding: 2px 4px; }
    .slot-label-cell small { font-size: 7px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid" style="padding:0 16px;">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-clock"></i>
            </div>
            <div>
                <h1>Horaire par Enseignant</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Planning hebdomadaire des cours
                </div>
            </div>
        </div>
        <div class="year-badge">
            <i class="fa fa-check-circle"></i>
            <?= htmlspecialchars($activeYear['year'] ?? 'Année en cours') ?>
        </div>
    </div>

    <div class="row">
        <!-- ═══ SIDEBAR GAUCHE ═══ -->
        <div class="col-lg-3 col-md-4">
            <div class="sidebar-card">
                <div class="card-title">
                    <i class="fa fa-search"></i> Sélectionner
                </div>
                <form method="GET">
                    <select name="teacher_id" onchange="this.form.submit()">
                        <option value="">— Choisir un enseignant —</option>
                        <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $sel_teacher==$t['id']?'selected':'' ?>>
                            <?= htmlspecialchars($t['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <?php if ($sel_teacher): ?>
                <a href="horaire_enseignant_pdf.php?teacher_id=<?= $sel_teacher ?>" target="_blank" class="btn-pro btn-pdf">
                    <i class="fa fa-file-pdf"></i> Exporter en PDF
                </a>
                <?php endif; ?>
            </div>

            <!-- Charges hebdomadaires -->
            <div class="sidebar-card">
                <div class="card-title">
                    <i class="fa fa-bar-chart"></i> Charges hebdomadaires
                </div>
                <?php if (!empty($workload)): ?>
    <?php foreach ($workload as $w): ?>
    <div class="workload-item">
        <div class="wl-header">
            <span><?= htmlspecialchars($w['name']) ?></span>
            <?php 
                // Si les données sont déjà en heures et minutes
                $h = (int)($w['heures'] ?? 0);
                $m = (int)($w['minutes'] ?? 0);
                $chargeFormatted = $h . 'h' . str_pad($m, 2, '0', STR_PAD_LEFT);
                
                // Calculer le total d'heures pour la barre de progression
                $totalHeures = $h + ($m / 60);
            ?>
            <strong><?= $chargeFormatted ?>'</strong>
        </div>
        <div class="workload-bar">
            <div class="workload-fill" style="width:<?= min(100, ($totalHeures / 30) * 100) ?>%;"></div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="color:#94a3b8;font-size:13px;text-align:center;margin:12px 0 0;">
        Aucune charge enregistrée
    </p>
<?php endif; ?>
            </div>
        </div>

        <!-- ═══ GRILLE ═══ -->
        <div class="col-lg-9 col-md-8">
            <?php if ($sel_teacher): ?>
           <?php
$totalCourses = 0;
$totalMinutes = 0;

foreach ($allSlots as $slot) {

    $isBreak = (
        strpos(strtolower($slot['label'] ?? ''), 'récré') !== false ||
        strpos(strtolower($slot['label'] ?? ''), 'pause') !== false ||
        strpos(strtolower($slot['label'] ?? ''), 'déjeuner') !== false
    );

    if ($isBreak) continue;

    foreach ($DAYS as $day) {

        $cell = $grid[$day][$slot['id']] ?? null;

        if ($cell) {
            $totalCourses++;

            $start = strtotime($slot['start_time']);
            $end   = strtotime($slot['end_time']);

            $totalMinutes += ($end - $start) / 60;
        }
    }
}

$heures  = floor($totalMinutes / 60);
$minutes = $totalMinutes % 60;
?>
            <div class="grid-wrapper">
                <div class="teacher-header">
                    <div class="teacher-name">
                        <i class="fa fa-user-circle"></i>
                        <?= htmlspecialchars($teacher_name) ?>
                    </div>
                    <div class="teacher-stats">
                        <span>
                            <i class="fa fa-clock-o"></i>
                          <strong><?= $heures ?>h<?= str_pad($minutes, 2, '0', STR_PAD_LEFT) ?> / semaine</strong>
                        </span>
                        <span>
                            <i class="fa fa-book"></i>
                            <strong><?= $totalCourses ?></strong>
                            <span class="stat-label">cours</span>
                        </span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="schedule-table" id="scheduleTable">
                        <thead>
                            <tr>
                                <th style="min-width:80px;">Créneau</th>
                                <?php foreach ($DAYS as $d): ?>
                                <th><?= $d ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                       <?php foreach ($allSlots as $slot): ?>

<?php
$isBreak = (
    strpos(strtolower($slot['label'] ?? ''), 'récré') !== false ||
    strpos(strtolower($slot['label'] ?? ''), 'pause') !== false ||
    strpos(strtolower($slot['label'] ?? ''), 'déjeuner') !== false
);
?>

<tr>

<td class="slot-label-cell">
    <?= htmlspecialchars($slot['label'] ?? '') ?>
    <small>
        <?= substr($slot['start_time'],0,5) ?> – <?= substr($slot['end_time'],0,5) ?>
    </small>
</td>

<?php foreach ($DAYS as $day): ?>
<?php $cell = $grid[$day][$slot['id']] ?? null; ?>

<td>
    <?php if ($isBreak): ?>
        <div class="cell-break">
            <i class="fa fa-coffee"></i> Pause
        </div>

    <?php elseif ($cell): ?>
        <div class="cell-course">
            <?= htmlspecialchars($cell['course_name']) ?>

            <div class="class-info">
                <?= htmlspecialchars($cell['class_name'].' '.($cell['option_name']??'')) ?>

                <?php if (!empty($cell['salle'])): ?>
                    <span class="room-info">
                        • <?= htmlspecialchars($cell['salle']) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

    <?php else: ?>
        —
    <?php endif; ?>
</td>

<?php endforeach; ?>

</tr>

<?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php else: ?>
            <div class="empty-message">
                <i class="fa fa-user"></i>
                <h3>Sélectionnez un enseignant</h3>
                <p>Choisissez un enseignant dans la liste pour voir son planning hebdomadaire.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>

<?php include_once("footer.php"); ?>