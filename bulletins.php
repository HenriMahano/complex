<?php
session_start();
require_once("permission.php");
protectPage(['DE','Cyber_IT']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");

$gradeObj   = new Grade();
$classObj   = new classes();
$yearObj    = new schoolyear();
$studentObj = new student();

$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];
$allClasses = $classObj->fetchAllclasses();

$selected_class   = isset($_GET['class_id'])   ? (int)$_GET['class_id']   : 0;
$selected_student = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;

$students   = [];
$bulletin   = null;
$studentInfo = null;

if ($selected_class) {
    $con  = $studentObj->getConnection();
    $sql  = "SELECT s.id, s.fname, s.lname, s.sname, s.matricule
             FROM student_enrollment_tb se
             JOIN student_tb s ON s.id = se.student_id
             JOIN year_tb y ON y.id = se.year_id
             WHERE se.class_id = :cid AND se.status='active' AND y.active=1
             ORDER BY s.lname, s.fname";
    $stmt = $con->prepare($sql);
    $stmt->execute([':cid' => $selected_class]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($selected_class && $selected_student) {
    $studentInfo = $studentObj->fetchOneById($selected_student);
    $bulletin    = $gradeObj->computeBulletin($selected_student, $selected_class, $year_id);
    $rang        = $gradeObj->getAnnualRank($selected_student, $selected_class, $year_id);
    $rang_p = [
        1 => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p1']),
        2 => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p2']),
        'e1' => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['exam1']),
        's1' => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p1','p2','exam1']),
        3 => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p3']),
        4 => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p4']),
        'e2' => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['exam2']),
        's2' => $gradeObj->getPeriodRank($selected_student, $selected_class, $year_id, ['p3','p4','exam2']),
    ];
    $application = $bulletin['application'];
    $cours_echoues = $bulletin['cours_echoues'];
}

function pts($v) { return $v !== null ? ($v == (int)$v ? (int)$v : $v) : '-'; }

$decision = $bulletin['decision'] ?? 'N/A';
require_once __DIR__ . '/vendor/autoload.php';
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
?>
<?php include_once("nav.php"); ?>

<style>
:root {
    --primary: #0f172a;
    --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    --accent: #2563eb;
    --accent-light: #3b82f6;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --surface: #f1f5f9;
    --card: #ffffff;
    --border: #e2e8f0;
    --text: #0f172a;
    --text-muted: #64748b;
    --shadow: 0 4px 24px rgba(15,23,42,0.08);
    --radius: 16px;
    --radius-sm: 10px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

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
    margin: 0 16px 28px;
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
}
.btn-pro:hover { transform: translateY(-2px); }
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: #fff;
    box-shadow: 0 4px 16px rgba(37,99,235,0.25);
}
.btn-primary:hover { box-shadow: 0 8px 30px rgba(37,99,235,0.35); color: #fff; }
.btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    box-shadow: 0 4px 16px rgba(16,185,129,0.25);
}
.btn-success:hover { box-shadow: 0 8px 30px rgba(16,185,129,0.35); color: #fff; }
.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
}
.btn-outline {
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
}
.btn-outline:hover { background: var(--border); }

/* ── FILTER CARD ── */
.filter-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 24px 28px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    margin: 0 16px 24px;
}
.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-end;
}
.filter-group {
    flex: 1;
    min-width: 160px;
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
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
}
.filter-group select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.filter-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* ── BULLETIN CARD ── */
.bulletin-card {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin: 0 16px 24px;
}
.bulletin-card .card-head {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fafbfc;
}
.bulletin-card .card-head h2 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.bulletin-card .card-head h2 i { color: var(--accent); }
.bulletin-card .card-body { padding: 24px; }

/* ── BULLETIN PRINT ── */
#bulletinPrint {
    font-family: Arial, sans-serif;
    font-size: 11px;
    color: #000;
    background: #fff;
    width: 100%;
    max-width: 820px;
    margin: 0 auto;
}
#bulletinPrint table {
    border-collapse: collapse;
    width: 100%;
}
#bulletinPrint td, #bulletinPrint th {
    border: 1px solid #000;
    padding: 2px 4px;
    vertical-align: middle;
}
#bulletinPrint .bg-black { background: #000; color: #fff; font-weight: bold; }
#bulletinPrint .bg-grey  { background: #d1d5db; font-weight: bold; }
#bulletinPrint .bg-light { background: #f3f4f6; }
#bulletinPrint .text-center { text-align: center; }
#bulletinPrint .text-bold   { font-weight: bold; }
#bulletinPrint .text-right  { text-align: right; }
.decision-passe    { color: #059669; font-weight: bold; }
.decision-repechage{ color: #d97706; font-weight: bold; }
.decision-double   { color: #dc2626; font-weight: bold; }
.bg-blue-light { background: #dbeafe; }

/* ── EMPTY STATE ── */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-muted);
}
.empty-state i {
    font-size: 56px;
    display: block;
    margin-bottom: 16px;
    opacity: 0.3;
}
.empty-state h3 { color: var(--text); margin-bottom: 4px; }

/* ── FORMULAIRES ── */
.form-section {
    margin-top: 24px;
    padding: 20px;
    background: #f8fafc;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
}
.form-section h5 {
    font-weight: 700;
    color: var(--text);
    margin-bottom: 12px;
}
.form-section .form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.form-section .form-group {
    flex: 1;
    min-width: 150px;
}
.form-section .form-group label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text);
    display: block;
    margin-bottom: 4px;
}
.form-section .form-group input {
    width: 100%;
    padding: 8px 12px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px;
    transition: var(--transition);
}
.form-section .form-group input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
}
.form-section .badge-percent {
    padding: 2px 10px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}
.badge-success { background: #d1fae5; color: #065f46; }
.badge-danger { background: #fecaca; color: #991b1b; }

/* ── IMPRESSION ── */
@media print {
    body * { visibility: hidden; }
    #bulletinPrint, #bulletinPrint * { visibility: visible; }
    #bulletinPrint {
        position: absolute; left: 0; top: 0;
        width: 100%; max-width: 100%;
        font-size: 9px;
    }
    .no-print { display: none !important; }
    .page-header, .filter-card, .bulletin-card .card-head { display: none !important; }
    .bulletin-card { border: none !important; box-shadow: none !important; margin: 0 !important; }
    .bulletin-card .card-body { padding: 0 !important; }
    @page { size: A4 portrait; margin: 8mm; }
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .page-header { padding: 20px; margin: 0 8px 20px; flex-direction: column; align-items: stretch; }
    .filter-card { padding: 16px; margin: 0 8px 16px; }
    .filter-row { flex-direction: column; }
    .filter-group { min-width: 100%; }
    .filter-actions { width: 100%; }
    .filter-actions .btn-pro { flex: 1; justify-content: center; }
    .bulletin-card { margin: 0 8px 16px; }
    .bulletin-card .card-head { flex-wrap: wrap; gap: 8px; }
    .form-section .form-row { flex-direction: column; }
    .form-section .form-group { min-width: 100%; }
}
@media (max-width: 480px) {
    .page-header h1 { font-size: 18px; }
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    #bulletinPrint { font-size: 8px; }
    #bulletinPrint td, #bulletinPrint th { padding: 1px 2px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-file-text"></i>
            </div>
            <div>
                <h1>Bulletins de Points</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Année scolaire <strong><?= htmlspecialchars($activeYear['year']) ?></strong>
                    <?php if ($selected_class && $studentInfo): ?>
                        &bull; <?= htmlspecialchars($studentInfo['fname'] . ' ' . $studentInfo['lname']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php if ($selected_student && $selected_class): ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button class="btn-pro btn-success" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
            <a href="bulletin_pdf.php?student_id=<?= $selected_student ?>&class_id=<?= $selected_class ?>"
               target="_blank" class="btn-pro btn-danger">
                <i class="fa fa-file-pdf"></i> PDF
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php include_once("alerts.php"); ?>

    <!-- ═══════ FILTRE ═══════ -->
    <div class="filter-card no-print">
        <form method="GET" action="bulletins.php" class="filter-row">
            <div class="filter-group">
                <label><i class="fa fa-graduation-cap"></i> Classe</label>
                <select name="class_id" id="classSelect" required>
                    <option value="">— Choisir une classe —</option>
                    <?php foreach ($allClasses as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selected_class == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['class'] . ' — ' . $c['option_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fa fa-user"></i> Élève</label>
                <select name="student_id" id="studentSelect">
                    <option value="">— Choisir un élève —</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $selected_student == $s['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['matricule'] . ' — ' . $s['fname'] . ' ' . $s['lname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-pro btn-primary">
                    <i class="fa fa-eye"></i> Afficher
                </button>
                <a href="bulletins.php" class="btn-pro btn-outline">
                    <i class="fa fa-undo"></i>
                </a>
            </div>
        </form>
    </div>

    <?php if ($bulletin && $studentInfo): ?>
    <!-- ═══════ BULLETIN ═══════ -->
    <div class="bulletin-card">
        <div class="card-head no-print">
            <h2><i class="fa fa-file-text-o"></i> Bulletin officiel</h2>
            <span style="font-size:12px;color:var(--text-muted);font-weight:600;">
                <?= htmlspecialchars($studentInfo['fname'] . ' ' . $studentInfo['lname']) ?>
                · <?= htmlspecialchars($studentInfo['matricule']) ?>
            </span>
        </div>
        <div class="card-body">
            <div id="bulletinPrint">

                <!-- ── EN-TÊTE ── -->
                <table style="border:2px solid #000; margin-bottom:2px;">
                    <tr>
                        <td style="width:70px; border:none; text-align:center; vertical-align:middle; padding:4px;">
                            <img src="images/logo/logo_black.png" style="height:50px; width:auto;">
                        </td>
                        <td style="border:none; text-align:center; vertical-align:middle; padding:4px;">
                            <div style="font-size:11px; font-weight:bold; text-transform:uppercase;">
                                République Démocratique du Congo
                            </div>
                            <div style="font-size:10px; font-weight:bold; text-transform:uppercase;">
                                Ministère de l'Éducation Nationale et Nouvelle Citoyenneté
                            </div>
                            <hr style="border:1px solid #000; margin:2px 0;">
                            <div style="font-size:18px; font-weight:800; text-transform:uppercase; letter-spacing:1px;">
                                BULLETIN DE L'INSTITUT DE GOMA
                            </div>
                        </td>
                        <td style="width:70px; border:none; text-align:center; vertical-align:middle; padding:4px;">
                            <img src="images/logo/logo_min_edu_nc.png" style="height:50px; width:auto;">
                        </td>
                    </tr>
                </table>

                <!-- ── IDENTITÉ ── -->
                <table style="font-size:11px; margin-bottom:2px; border:1px solid #000;">
                    <tr>
                        <td style="border:none; width:45%; padding:6px 10px;">
                            <b>ÉLÈVE :</b> 
                            <strong style="font-size:13px;"><?= strtoupper($studentInfo['fname'].' '.$studentInfo['lname'].' '.$studentInfo['sname']) ?></strong>
                            &nbsp;&nbsp; <b>SEXE :</b>
                            <strong><?= $studentInfo['sex'] ?? '-' ?></strong>
                        </td>
                        <td style="border:none; padding:6px 10px;">
                            <b>CLASSE :</b>
                            <strong><?= htmlspecialchars($studentInfo['class'].' '.$studentInfo['options']) ?></strong>
                        </td>
                        <td style="border:1px solid #000; width:80px; text-align:center; padding:4px;">
                            <?php if (!empty($studentInfo['image']) && file_exists('images/student/'.$studentInfo['image'])): ?>
                                <img src="images/student/<?= htmlspecialchars($studentInfo['image']) ?>"
                                     style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
                            <?php else: ?>
                                <div style="width:60px;height:60px;background:#f3f4f6;line-height:60px;font-size:10px;color:#9ca3af;margin:0 auto;border-radius:4px;">
                                    <i class="fa fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="border:none; padding:4px 10px; text-transform:uppercase;">
                            <b>NÉ(E) À :</b> <?= htmlspecialchars($studentInfo['pob'] ?? '') ?>,
                            &nbsp;<b>LE :</b>
                            <?php
                            if (!empty($studentInfo['dob'])) {
                                $date = DateTime::createFromFormat('d/m/Y', $studentInfo['dob']);
                                echo $date ? $date->format('d/m/Y') : date('d/m/Y', strtotime($studentInfo['dob']));
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td style="border:none; padding:4px 10px;">
                            <b>MATRICULE :</b> <?= htmlspecialchars($studentInfo['matricule']) ?>
                        </td>
                        <td style="border:none;"></td>
                    </tr>
                </table>

                <!-- ── TITRE ANNÉE ── -->
                <table style="margin-bottom:2px;">
                    <tr>
                        <td class="text-center text-bold" style="font-size:11px; background:#e5e7eb; padding:2px;">
                            BULLETIN — ANNÉE SCOLAIRE <?= htmlspecialchars($activeYear['year']) ?>
                        </td>
                    </tr>
                </table>

                <!-- ── TABLEAU PRINCIPAL ── -->
                <?php
                $rows    = $bulletin['rows'];
                $conduct = $bulletin['conduct'];
                $groupes = $bulletin['groupes'];
                $sum_mp  = $bulletin['global_sum_mp'];
                $sum_me  = $bulletin['global_sum_me'];
                $sum_ms  = $bulletin['global_sum_ms'];
                $sum_gen = $bulletin['global_sum_gen'];
                $denom_mp  = $bulletin['denom_mp'];
                $denom_me  = $bulletin['denom_me'];

                $rowsByOrdre = [];
                foreach ($rows as $row) { $rowsByOrdre[$row['ordre']][] = $row; }
                ksort($rowsByOrdre);
                ksort($groupes);
                ?>
                <table>
                    <thead>
                        <tr class="bg-black" style="font-size:9px;">
                            <th rowspan="2" style="width:120px; text-align:left; padding:4px 8px;">BRANCHES</th>
                            <th colspan="3" class="text-center">PREMIER SEMESTRE</th>
                            <th rowspan="2" class="text-center" style="width:32px;">TOTAL<br>SEM 1</th>
                            <th colspan="3" class="text-center">SECOND SEMESTRE</th>
                            <th rowspan="2" class="text-center" style="width:32px;">TOTAL<br>SEM 2</th>
                            <th rowspan="2" class="text-center" style="width:38px;">T.G</th>
                            <th colspan="2" class="text-center" style="width:70px;">EXAMEN DE REPÊCHAGE</th>
                        </tr>
                        <tr class="bg-grey" style="font-size:8px;">
                            <th class="text-center" style="width:26px;">1<sup>ère</sup>P</th>
                            <th class="text-center" style="width:26px;">2<sup>ème</sup>P</th>
                            <th class="text-center" style="width:30px;">EXAM</th>
                            <th class="text-center" style="width:26px;">3<sup>ème</sup>P</th>
                            <th class="text-center" style="width:26px;">4<sup>ème</sup>P</th>
                            <th class="text-center" style="width:30px;">EXAM</th>
                            <th class="text-center" style="width:28px;">%</th>
                            <th class="text-center" style="width:42px;">Sign. Prof</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $alt = false;
                    foreach ($rowsByOrdre as $ordre => $groupRows):
                        $grp = $groupes[$ordre];
                    ?>
                    <tr class="bg-black text-bold" style="font-size:9px;">
                        <td style="padding:2px 6px;">MAXIMA</td>
                        <td class="text-center"><?= $grp['mp'] ?></td>
                        <td class="text-center"><?= $grp['mp'] ?></td>
                        <td class="text-center"><?= $grp['me'] ?></td>
                        <td class="text-center"><?= $grp['ms'] ?></td>
                        <td class="text-center"><?= $grp['mp'] ?></td>
                        <td class="text-center"><?= $grp['mp'] ?></td>
                        <td class="text-center"><?= $grp['me'] ?></td>
                        <td class="text-center"><?= $grp['ms'] ?></td>
                        <td class="text-center"><?= $grp['sum_gen'] ?></td>
                        <td class="text-center" colspan="2"></td>
                    </tr>
                    <?php foreach ($groupRows as $row):
                        $bg = $alt ? 'background:#f9fafb;' : '';
                        $alt = !$alt;
                        $mp = $row['max_periode']; $me = $row['max_exam']; $ms = $row['max_sem']; $mg = $row['max_gen'];
                        $cc = function($pts, $max) {
                            if ($pts === null || $max <= 0) return '';
                            return $pts < ($max / 2) ? 'color:#dc2626;font-weight:bold;' : '';
                        };
                        $tg_display = pts($row['tot_gen']);
                        $tg_style = '';
                        if ($row['tot_gen'] !== null && $mg > 0 && $row['tot_gen'] / $mg < 0.5) {
                            $tg_style = 'color:#dc2626;font-weight:bold;';
                        }
                        if ($row['tot_gen_rep'] !== null) {
                            $tg_display = pts($row['tot_gen_rep']);
                            $pct_rep_tg = $mg > 0 ? ($row['tot_gen_rep'] / $mg * 100) : 0;
                            $tg_style = $pct_rep_tg >= 50 ? 'color:#059669;font-weight:bold;' : 'color:#dc2626;font-weight:bold;';
                        }
                        $rep_str = '';
                        if ($row['rep_pct'] !== null) {
                            $rc = $row['rep_pct'] >= 50 ? 'color:#059669;font-weight:bold;' : 'color:#dc2626;font-weight:bold;';
                            $rep_str = '<span style="'.$rc.'">'.$row['rep_pct'].'%</span>';
                        }
                    ?>
                    <tr style="<?= $bg ?>">
                        <td style="padding:1px 6px;"><?= htmlspecialchars($row['name']) ?></td>
                        <td class="text-center" style="<?= $cc($row['p1'],$mp) ?>"><?= pts($row['p1']) ?></td>
                        <td class="text-center" style="<?= $cc($row['p2'],$mp) ?>"><?= pts($row['p2']) ?></td>
                        <td class="text-center" style="<?= $cc($row['exam1'],$me) ?>"><?= pts($row['exam1']) ?></td>
                        <?php
                        $s1 = $row['tot_sem1'];
                        $s1_style = ($s1 !== null && $ms > 0 && $s1 / $ms < 0.5) ? 'color:#dc2626;font-weight:bold;' : '';
                        ?>
                        <td class="text-center" style="<?= $s1_style ?>"><?= pts($s1) ?></td>
                        <td class="text-center" style="<?= $cc($row['p3'],$mp) ?>"><?= pts($row['p3']) ?></td>
                        <td class="text-center" style="<?= $cc($row['p4'],$mp) ?>"><?= pts($row['p4']) ?></td>
                        <td class="text-center" style="<?= $cc($row['exam2'],$me) ?>"><?= pts($row['exam2']) ?></td>
                        <?php
                        $s2 = $row['tot_sem2'];
                        $s2_style = ($s2 !== null && $ms > 0 && $s2 / $ms < 0.5) ? 'color:#dc2626;font-weight:bold;' : '';
                        ?>
                        <td class="text-center" style="<?= $s2_style ?>"><?= pts($s2) ?></td>
                        <td class="text-center" style="<?= $tg_style ?>"><?= $tg_display ?></td>
                        <td class="text-center"><?= $rep_str ?></td>
                        <td class="text-center"></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endforeach; ?>
                    </tbody>

                    <tfoot>
                        <tr class="bg-black text-bold" style="font-size:9px;">
                            <td>MAXIMA GÉNÉRAUX</td>
                            <td class="text-center"><?= $sum_mp ?></td>
                            <td class="text-center"><?= $sum_mp ?></td>
                            <td class="text-center"><?= $sum_me ?></td>
                            <td class="text-center"><?= $sum_ms ?></td>
                            <td class="text-center"><?= $sum_mp ?></td>
                            <td class="text-center"><?= $sum_mp ?></td>
                            <td class="text-center"><?= $sum_me ?></td>
                            <td class="text-center"><?= $sum_ms ?></td>
                            <td class="text-center"><?= $sum_gen ?></td>
                            <td class="text-center" colspan="2"></td>
                        </tr>

                        <tr class="text-bold" style="font-size:10px; background:#f8fafc;">
                            <td><i>TOTAUX</i></td>
                            <?php
                            $tot_p1 = array_sum(array_filter(array_column($rows,'p1'), fn($v)=>$v!==null));
                            $tot_p2 = array_sum(array_filter(array_column($rows,'p2'), fn($v)=>$v!==null));
                            $tot_e1 = array_sum(array_filter(array_column($rows,'exam1'), fn($v)=>$v!==null));
                            $tot_ts1 = $bulletin['sem1_total'];
                            $tot_p3 = array_sum(array_filter(array_column($rows,'p3'), fn($v)=>$v!==null));
                            $tot_p4 = array_sum(array_filter(array_column($rows,'p4'), fn($v)=>$v!==null));
                            $tot_e2 = array_sum(array_filter(array_column($rows,'exam2'), fn($v)=>$v!==null));
                            $tot_ts2 = $bulletin['sem2_total'];
                            $tot_gen = $bulletin['grand_total'];
                            ?>
                            <td class="text-center"><?= $tot_p1 ?></td>
                            <td class="text-center"><?= $tot_p2 ?></td>
                            <td class="text-center"><?= $tot_e1 ?></td>
                            <td class="text-center"><?= $tot_ts1 ?></td>
                            <td class="text-center"><?= $tot_p3 ?></td>
                            <td class="text-center"><?= $tot_p4 ?></td>
                            <td class="text-center"><?= $tot_e2 ?></td>
                            <td class="text-center"><?= $tot_ts2 ?></td>
                            <td class="text-center"><?= $tot_gen ?></td>
                            <td colspan="2"></td>
                        </tr>

                        <tr style="font-size:9px;">
                            <td class="text-bold">POURCENTAGE</td>
                            <?php
                            $pct_p1 = $denom_mp > 0 ? round($tot_p1/$denom_mp*100,1).'%' : '-';
                            $pct_p2 = $denom_mp > 0 ? round($tot_p2/$denom_mp*100,1).'%' : '-';
                            $pct_e1 = $denom_me > 0 ? round($tot_e1/$denom_me*100,1).'%' : '-';
                            $pct_s1 = $bulletin['sem1_max'] > 0 ? round($bulletin['sem1_total']/$bulletin['sem1_max']*100,1).'%' : '-';
                            $pct_p3 = $denom_mp > 0 ? round($tot_p3/$denom_mp*100,1).'%' : '-';
                            $pct_p4 = $denom_mp > 0 ? round($tot_p4/$denom_mp*100,1).'%' : '-';
                            $pct_e2 = $denom_me > 0 ? round($tot_e2/$denom_me*100,1).'%' : '-';
                            $pct_s2 = $bulletin['sem2_max'] > 0 ? round($bulletin['sem2_total']/$bulletin['sem2_max']*100,1).'%' : '-';
                            $pct_gen = $bulletin['pct_general'] !== null ? $bulletin['pct_general'].'%' : '-';
                            ?>
                            <td class="text-center"><?= $pct_p1 ?></td>
                            <td class="text-center"><?= $pct_p2 ?></td>
                            <td class="text-center"><?= $pct_e1 ?></td>
                            <td class="text-center"><?= $pct_s1 ?></td>
                            <td class="text-center"><?= $pct_p3 ?></td>
                            <td class="text-center"><?= $pct_p4 ?></td>
                            <td class="text-center"><?= $pct_e2 ?></td>
                            <td class="text-center"><?= $pct_s2 ?></td>
                            <td class="text-center text-bold"><?= $pct_gen ?></td>
                            <td colspan="2" class="text-center" style="font-size:9px;">
                                <?php
                                $d = $bulletin['decision'];
                                if ($d === 'PASSE')
                                    echo '<span class="decision-passe">Passe(1)</span>';
                                elseif ($d === 'REPECHAGE_COURS')
                                    echo '<span class="decision-repechage">Repêchage(1)</span>';
                                else
                                    echo '<span class="decision-double">Double(1)</span>';
                                ?>
                            </td>
                        </tr>

                        <tr style="font-size:8px;">
                            <td class="text-bold">Place/Nbre d'élève</td>
                            <td class="text-center"><?= $rang_p[1]['rank'].'/'.$rang_p[1]['total'] ?></td>
                            <td class="text-center"><?= $rang_p[2]['rank'].'/'.$rang_p[2]['total'] ?></td>
                            <td class="text-center"><?= $rang_p['e1']['rank'].'/'.$rang_p['e1']['total'] ?></td>
                            <td class="text-center"><?= $rang_p['s1']['rank'].'/'.$rang_p['s1']['total'] ?></td>
                            <td class="text-center"><?= $rang_p[3]['rank'].'/'.$rang_p[3]['total'] ?></td>
                            <td class="text-center"><?= $rang_p[4]['rank'].'/'.$rang_p[4]['total'] ?></td>
                            <td class="text-center"><?= $rang_p['e2']['rank'].'/'.$rang_p['e2']['total'] ?></td>
                            <td class="text-center"><?= $rang_p['s2']['rank'].'/'.$rang_p['s2']['total'] ?></td>
                            <td class="text-center"><?= $rang['rank'].'/'.$rang['total'] ?></td>
                            <td colspan="2"></td>
                        </tr>

                        <tr style="font-size:9px;">
                            <td class="text-bold">APPLICATION</td>
                            <td class="text-center text-bold"><?= $application[1] ?></td>
                            <td class="text-center text-bold"><?= $application[2] ?></td>
                            <td></td>
                            <td class="text-center text-bold bg-blue-light"><?= $application['s1'] ?></td>
                            <td class="text-center text-bold"><?= $application[3] ?></td>
                            <td class="text-center text-bold"><?= $application[4] ?></td>
                            <td></td>
                            <td class="text-center text-bold bg-blue-light"><?= $application['s2'] ?></td>
                            <td colspan="3"></td>
                        </tr>

                        <tr style="font-size:9px;">
                            <td class="text-bold">CONDUITE</td>
                            <td class="text-center text-bold"><?= htmlspecialchars($conduct[1]['conduite']) ?></td>
                            <td class="text-center text-bold"><?= htmlspecialchars($conduct[2]['conduite']) ?></td>
                            <td></td>
                            <td class="text-center text-bold bg-blue-light"><?= htmlspecialchars($conduct['s1']['conduite']) ?></td>
                            <td class="text-center text-bold"><?= htmlspecialchars($conduct[3]['conduite']) ?></td>
                            <td class="text-center text-bold"><?= htmlspecialchars($conduct[4]['conduite']) ?></td>
                            <td></td>
                            <td class="text-center text-bold bg-blue-light"><?= htmlspecialchars($conduct['s2']['conduite']) ?></td>
                            <td colspan="3"></td>
                        </tr>

                        <tr style="font-size:9px; height:28px;">
                            <td class="text-bold">SIGNATURE</td>
                            <td colspan="4"></td>
                            <td colspan="4"></td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>

                <!-- ── MENTIONS LÉGALES ── -->
                <?php
                $d = $bulletin['decision'];
                $ce = $bulletin['cours_echoues'];
                switch($d){
                    case 'PASSE':
                        $m1 = "- L'élève ne pourra passer dans la classe supérieure s'il n'a subi avec succès un examen de repêchage en ......................................................(1)";
                        $m2 = "- L'élève passe dans la classe supérieure <strong>[X]</strong>";
                        $m3 = "- L'élève double sa classe (1)";
                        break;
                    case 'REPECHAGE_COURS':
                        $codes = implode(', ', $ce);
                        $m1 = "- L'élève ne pourra passer dans la classe supérieure s'il n'a subi avec succès un examen de repêchage en : <strong>".$codes."</strong> ...............<strong>[X]</strong>";
                        $m2 = "- L'élève passe dans la classe supérieure (1)";
                        $m3 = "- L'élève double sa classe (1)";
                        break;
                    case 'REPECHAGE':
                        $m1 = "- L'élève ne pourra passer dans la classe supérieure s'il n'a subi avec succès un examen de repêchage en ......................................................<strong>[X]</strong>";
                        $m2 = "- L'élève passe dans la classe supérieure (1)";
                        $m3 = "- L'élève double sa classe (1)";
                        break;
                    default:
                        $m1 = "- L'élève ne pourra passer dans la classe supérieure s'il n'a subi avec succès un examen de repêchage en ......................................................(1)";
                        $m2 = "- L'élève passe dans la classe supérieure (1)";
                        $m3 = "- L'élève double sa classe <strong>[X]</strong>";
                        break;
                }
                ?>
                <div style="margin-top:4px; font-size:8px; border:1px solid #000; padding:4px 6px; line-height:1.6;">
                    <?= $m1 ?><br><?= $m2 ?><br><?= $m3 ?>
                </div>

                <!-- ── QR + SIGNATURES ── -->
                <?php if ($studentInfo && $bulletin):
                    $qrData = implode("\n", [
                        "INSTIGO - BULLETIN OFFICIEL",
                        "Nom: " . strtoupper(($studentInfo['fname'] ?? '') . ' ' . ($studentInfo['lname'] ?? '') . ' ' . ($studentInfo['sname'] ?? '')),
                        "Matricule: " . ($studentInfo['matricule'] ?? ''),
                        "Classe: " . ($studentInfo['class'] ?? '') . ' ' . ($studentInfo['options'] ?? ''),
                        "Pourcentage: " . ($bulletin['pct_general'] ?? '-') . "%",
                        "Decision: " . $decision,
                        "Annee: " . date('Y')
                    ]);
                    try {
                        $builder = new Builder();
                        $result = $builder->build(
                            writer: new PngWriter(),
                            data: $qrData,
                            size: 120,
                            margin: 5
                        );
                        $qrImage = $result->getDataUri();
                    } catch (Exception $e) {
                        $qrImage = '';
                    }
                ?>
                <table style="margin-top:6px; border:none; width:100%;">
                    <tr>
                        <td style="border:none; width:30%; text-align:center; vertical-align:top;">
                            <?php if ($qrImage): ?>
                                <img src="<?= $qrImage ?>" style="width:60px;height:60px;">
                                <div style="font-size:7px;">Bulletin vérifié</div>
                            <?php endif; ?>
                        </td>
                        <td style="border:none; width:35%; text-align:center; vertical-align:top; padding-top:8px;">
                            Fait à Goma, le &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; / &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; /<?= date('Y') ?>
                        </td>
                        <td style="border:none; width:35%; text-align:center; font-weight:bold; vertical-align:top; padding-top:8px;">
                            Le Chef d'Établissement<br><br><br>
                            Séverin MANYURE BANGA
                        </td>
                    </tr>
                    <tr>
                        <td style="border:none; text-align:center; font-size:8px; padding-top:4px;">
                            Signature de l'élève
                        </td>
                        <td style="border:none;"></td>
                        <td style="border:none;"></td>
                    </tr>
                </table>
                <?php endif; ?>

                <div style="margin-top:4px; font-size:7px; display:flex; justify-content:space-between;">
                    <span>(1) Note importante : Le bulletin est sans valeur s'il est raturé ou surchargé</span>
                    <span>IDG/BL/<?= date('Y') ?></span>
                </div>
            </div>

            <!-- ── FORMULAIRES (no-print) ── -->
            <div class="form-section no-print">
                <h5><i class="fa fa-edit" style="color:var(--accent);"></i> Saisie de la Conduite</h5>
                <p style="font-size:12px;color:var(--text-muted);">
                    L'Application est calculée automatiquement selon le % de l'élève à chaque période.
                </p>
                <form action="gradeprocess.php" method="POST">
                    <input type="hidden" name="student_id" value="<?= $selected_student ?>">
                    <input type="hidden" name="year_id" value="<?= $year_id ?>">
                    <input type="hidden" name="class_id" value="<?= $selected_class ?>">
                    <div class="form-row">
                        <?php foreach([1=>'1ère P',2=>'2ème P',3=>'3ème P',4=>'4ème P'] as $p=>$lbl): ?>
                        <div class="form-group">
                            <label><?= $lbl ?></label>
                            <input type="text" name="cond<?= $p ?>" 
                                   value="<?= htmlspecialchars($conduct[$p]['conduite']) ?>" 
                                   maxlength="3" placeholder="A/B/C...">
                            <small style="font-size:11px;color:var(--text-muted);">
                                Application auto : <strong><?= $application[$p] ?></strong>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" name="saveConduct" class="btn-pro btn-primary" style="margin-top:8px;">
                        <i class="fa fa-save"></i> Enregistrer Conduite
                    </button>
                </form>
            </div>

            <!-- ── REPÊCHAGE ── -->
            <?php
            $has_repechage_allowed = false;
            if (!empty($bulletin['pct_general'])) {
                $has_repechage_allowed = ($bulletin['pct_general'] >= 50);
            }
            if ($has_repechage_allowed): 
            ?>
            <div class="form-section no-print">
                <h5><i class="fa fa-refresh" style="color:var(--warning);"></i> Points d'Examen de Repêchage</h5>
                <form action="gradeprocess.php" method="POST">
                    <input type="hidden" name="student_id" value="<?= $selected_student ?>">
                    <input type="hidden" name="year_id" value="<?= $year_id ?>">
                    <input type="hidden" name="class_id" value="<?= $selected_class ?>">
                    <div class="form-row">
                        <?php
                        $nb_affiche = 0;
                        foreach($rows as $row):
                            if ($row['max_gen'] <= 0 || $row['tot_gen'] === null) continue;
                            if (($row['tot_gen'] / $row['max_gen']) >= 0.5) continue;
                            $nb_affiche++;
                            $rep_val = $row['repechage'] !== null ? $row['repechage'] : '';
                            $rep_pct_str = '';
                            if ($row['rep_pct'] !== null) {
                                $cls = $row['rep_pct'] >= 50 ? 'badge-success' : 'badge-danger';
                                $rep_pct_str = ' <span class="badge-percent '.$cls.'">'.$row['rep_pct'].'%</span>';
                            }
                        ?>
                        <div class="form-group">
                            <label>
                                <strong><?= htmlspecialchars($row['name']) ?></strong>
                                <small style="color:var(--text-muted);">(max: <?= $row['max_sem'] ?>)</small>
                                <?= $rep_pct_str ?>
                            </label>
                            <input type="number" name="repechage[<?= $row['id'] ?>]"
                                   min="0" max="<?= $row['max_sem'] ?>" step="0.5"
                                   value="<?= $rep_val ?>"
                                   placeholder="Points...">
                        </div>
                        <?php endforeach; ?>
                        <?php if ($nb_affiche === 0): ?>
                        <div style="padding:12px 16px;background:#d1fae5;border-radius:8px;color:#065f46;width:100%;">
                            Aucune matière échouée — l'élève n'a pas besoin de repêchage.
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($nb_affiche > 0): ?>
                    <button type="submit" name="saveRepechage" class="btn-pro" style="background:var(--warning);color:#fff;margin-top:8px;">
                        <i class="fa fa-save"></i> Enregistrer Repêchage
                    </button>
                    <?php endif; ?>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($selected_class && $selected_student): ?>
    <div class="bulletin-card">
        <div class="card-body">
            <div class="empty-state">
                <i class="fa fa-exclamation-triangle"></i>
                <h3>Aucune note trouvée</h3>
                <p>Cet élève n'a pas encore de notes enregistrées pour cette classe.</p>
            </div>
        </div>
    </div>
    <?php elseif ($selected_class && empty($students)): ?>
    <div class="bulletin-card">
        <div class="card-body">
            <div class="empty-state">
                <i class="fa fa-users"></i>
                <h3>Aucun élève</h3>
                <p>Cette classe ne contient pas encore d'élèves inscrits.</p>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="bulletin-card">
        <div class="card-body">
            <div class="empty-state">
                <i class="fa fa-graduation-cap"></i>
                <h3>Sélectionnez une classe</h3>
                <p>Choisissez une classe pour afficher les bulletins.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    this.form.submit();
});

// Auto-submit quand un élève est sélectionné
document.getElementById('studentSelect').addEventListener('change', function() {
    if (this.value) this.form.submit();
});
</script>

<?php include_once("footer.php"); ?>