<?php
session_start();
require_once("permission.php");
protectPage(['Cyber_IT', 'DE']);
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

$selected_class = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$selected_sem   = isset($_GET['sem']) ? (int)$_GET['sem'] : 1;
if (!in_array($selected_sem, [1,2])) $selected_sem = 1;

$students = [];
$courses  = [];
$gradeMap = [];

$types = $selected_sem === 1
    ? ['p1' => '1ère P', 'p2' => '2ème P', 'exam1' => 'EXAMEN']
    : ['p3' => '3ème P', 'p4' => '4ème P', 'exam2' => 'EXAMEN'];

if ($selected_class) {
    $con  = $studentObj->getConnection();
    $sql  = "SELECT s.id, s.fname, s.lname, s.matricule
             FROM student_enrollment_tb se
             JOIN student_tb s ON s.id = se.student_id
             JOIN year_tb y ON y.id = se.year_id
             WHERE se.class_id = :cid AND se.status='active' AND y.active=1
             ORDER BY s.fname, s.lname";
    $stmt = $con->prepare($sql);
    $stmt->execute([':cid' => $selected_class]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $courses  = $gradeObj->getCoursesByClass($selected_class);
    $fullMap  = $gradeObj->getGradesByClass($selected_class, $year_id);
    $gradeMap = $fullMap;

    // Obtenir le nom de la classe
    $classInfo = $classObj->fetchOne($selected_class);
    $className = $classInfo['class'] ?? 'Classe';
    $optionName = $classInfo['options'] ?? '';
}
?>
<?php include_once("nav.php"); ?>

<style>
:root {
    --primary: #0f172a;
    --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    --accent: #2563eb;
    --accent-light: #3b82f6;
    --accent-gradient: linear-gradient(135deg, #2563eb, #7c3aed);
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

.midde_cont {
    background: var(--surface);
    min-height: 100vh;
    padding: 24px 0 60px;
}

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
    background: var(--accent-gradient);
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

.card-pro {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin: 0 16px 24px;
}
.card-head {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fafbfc;
}
.card-head h2 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.card-head .sem-badge {
    padding: 4px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
}
.sem-badge.sem1 { background: #dbeafe; color: #1d4ed8; }
.sem-badge.sem2 { background: #fef3c7; color: #92400e; }

.alert-info-custom {
    padding: 12px 20px;
    background: #eff6ff;
    border-left: 4px solid var(--accent);
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text);
    margin: 0 16px 16px;
}

.table-container { padding: 0 4px 4px 4px; overflow-x: auto; }
.table-pro {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.table-pro thead {
    background: var(--primary);
}
.table-pro thead th {
    padding: 8px 10px;
    color: #fff;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.1);
}
.table-pro thead th:first-child { text-align: left; }
.table-pro tbody td {
    padding: 6px 8px;
    vertical-align: middle;
    text-align: center;
    border: 1px solid var(--border);
}
.table-pro tbody td:first-child { text-align: left; }
.table-pro tbody tr:hover { background: #f8fafc; }
.table-pro tbody tr:nth-child(even) { background: #fafbfc; }
.table-pro tbody tr:nth-child(even):hover { background: #f1f5f9; }

.grade-inp {
    width: 56px;
    padding: 4px 2px;
    border: 2px solid var(--border);
    border-radius: 6px;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
    transition: var(--transition);
    background: #fff;
}
.grade-inp:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
}
.grade-inp:hover { border-color: var(--accent-light); }

.total-cell {
    font-weight: 800;
    font-size: 14px;
    color: var(--primary);
    min-width: 50px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
}
.empty-state i { font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.3; }
.empty-state h4 { color: var(--text); margin-bottom: 4px; }

.submit-wrap {
    padding: 20px 24px;
    background: #fafbfc;
    border-top: 1px solid var(--border);
    text-align: center;
}

@media (max-width: 768px) {
    .page-header { padding: 20px; margin: 0 8px 20px; flex-direction: column; }
    .filter-card { padding: 16px; margin: 0 8px 16px; }
    .filter-row { flex-direction: column; }
    .filter-group { min-width: 100%; }
    .card-pro { margin: 0 8px 16px; }
    .card-head { flex-wrap: wrap; gap: 8px; }
    .grade-inp { width: 44px; font-size: 11px; }
    .table-pro { font-size: 10px; }
    .table-pro thead th, .table-pro tbody td { padding: 4px 4px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-bar-chart"></i>
            </div>
            <div>
                <h1>Saisie des Points</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Année scolaire <strong><?= htmlspecialchars($activeYear['year']) ?></strong>
                    <?php if ($selected_class): ?>
                        &bull; Classe <strong><?= htmlspecialchars($className . ' ' . $optionName) ?></strong>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include_once("alerts.php"); ?>

    <!-- ═══════ FILTRE ═══════ -->
    <div class="filter-card">
        <form method="GET" action="points.php" class="filter-row">
            <div class="filter-group">
                <label><i class="fa fa-graduation-cap"></i> Classe</label>
                <select name="class_id" required>
                    <option value="">— Choisir une classe —</option>
                    <?php foreach ($allClasses as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selected_class == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['class'].' — '.$c['option_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fa fa-layer-group"></i> Semestre</label>
                <select name="sem">
                    <option value="1" <?= $selected_sem == 1 ? 'selected' : '' ?>>1er Semestre</option>
                    <option value="2" <?= $selected_sem == 2 ? 'selected' : '' ?>>2ème Semestre</option>
                </select>
            </div>
            <div class="filter-group" style="flex:0 0 auto;">
                <button type="submit" class="btn-pro btn-primary">
                    <i class="fa fa-search"></i> Afficher
                </button>
            </div>
        </form>
    </div>

    <?php if ($selected_class): ?>

    <!-- ═══════ TABLEAU DE SAISIE ═══════ -->
    <div class="card-pro">
        <div class="card-head">
            <h2>
                <i class="fa fa-edit"></i>
                <?= $selected_sem == 1 ? '1er' : '2ème' ?> Semestre
                <span class="sem-badge <?= $selected_sem == 1 ? 'sem1' : 'sem2' ?>">
                    <?= $selected_sem == 1 ? 'P1 - P2 - Examen1' : 'P3 - P4 - Examen2' ?>
                </span>
            </h2>
            <span style="font-size:12px;color:var(--text-muted);font-weight:600;">
                <?= count($students) ?> élève(s) · <?= count($courses) ?> matière(s)
            </span>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <i class="fa fa-book"></i>
                <h4>Aucune matière pour cette classe</h4>
                <p>
                    <a href="matieres.php?class_id=<?= $selected_class ?>" style="color:var(--accent);font-weight:600;">
                        Ajouter des matières →
                    </a>
                </p>
            </div>
        <?php elseif (empty($students)): ?>
            <div class="empty-state">
                <i class="fa fa-users"></i>
                <h4>Aucun élève inscrit</h4>
                <p>Cette classe ne contient pas encore d'élèves.</p>
            </div>
        <?php else: ?>

        <!-- ═══ RAPPEL MAXIMA ═══ -->
        <div class="alert-info-custom">
            <i class="fa fa-info-circle" style="color:var(--accent);"></i>
            <strong>Rappel :</strong> Chaque période = max de la matière. L'examen = 2 × ce max.
            Total semestre par matière = Période 1 + Période 2 + Examen.
        </div>

        <form action="gradeprocess.php" method="POST">
            <input type="hidden" name="class_id" value="<?= $selected_class ?>">
            <input type="hidden" name="year_id" value="<?= $year_id ?>">

            <div class="table-container">
                <table class="table-pro">
                    <thead>
                        <tr>
                            <th rowspan="2" style="vertical-align:middle;min-width:130px;text-align:left;">
                                Élève
                            </th>
                            <?php foreach ($courses as $course):
                                $mp = $course['max_periode'];
                                $me = $mp * 2;
                            ?>
                                <th class="text-center" colspan="3" style="min-width:130px;">
                                    <?= htmlspecialchars($course['name']) ?>
                                    <small style="font-size:8px;display:block;opacity:0.7;">
                                        Coef: <?= $course['coefficient'] ?>
                                    </small>
                                </th>
                            <?php endforeach; ?>
                            <th rowspan="2" style="vertical-align:middle;min-width:60px;">
                                Total
                            </th>
                        </tr>
                        <tr style="background:#1e293b; font-size:8px;">
                            <?php foreach ($courses as $course):
                                $mp = $course['max_periode'];
                                $me = $mp * 2;
                                $labels = array_values($types);
                            ?>
                                <th><?= $labels[0] ?><br><small>/<?= $mp ?></small></th>
                                <th><?= $labels[1] ?><br><small>/<?= $mp ?></small></th>
                                <th><?= $labels[2] ?><br><small>/<?= $me ?></small></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                        <tr>
                            <td style="text-align:left;">
                                <strong><?= htmlspecialchars($s['fname'] . ' ' . $s['lname']) ?></strong>
                                <div style="font-size:10px;color:var(--text-muted);">
                                    <?= $s['matricule'] ?>
                                </div>
                            </td>
                            <?php
                            $rowTotal = 0;
                            foreach ($courses as $course):
                                $mp = $course['max_periode'];
                                $me = $mp * 2;
                                $tkeys = array_keys($types);
                                $maxes = [$mp, $mp, $me];

                                for ($i = 0; $i < 3; $i++):
                                    $t = $tkeys[$i];
                                    $max = $maxes[$i];
                                    $val = $gradeMap[$s['id']][$course['id']][$t] ?? '';
                                    if ($val !== '') $rowTotal += $val;
                            ?>
                                <td>
                                    <input type="number"
                                        name="grades[<?= $s['id'] ?>][<?= $course['id'] ?>][<?= $t ?>]"
                                        class="grade-inp"
                                        min="0" max="<?= $max ?>" step="0.5"
                                        value="<?= $val ?>"
                                        data-sid="<?= $s['id'] ?>"
                                        placeholder="0">
                                </td>
                            <?php endfor; ?>
                            <?php endforeach; ?>
                            <td class="total-cell" id="row_<?= $s['id'] ?>">
                                <?= $rowTotal > 0 ? number_format($rowTotal, 1) : '-' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="submit-wrap">
                <button type="submit" name="saveGrades" class="btn-pro btn-success" style="padding:14px 40px;font-size:16px;">
                    <i class="fa fa-save"></i> Enregistrer les points
                </button>
                <p style="font-size:12px;color:var(--text-muted);margin-top:8px;">
                    <i class="fa fa-shield"></i> Les données sont sauvegardées instantanément
                </p>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <?php endif; ?>

</div>
</div>

<script>
// ── RECALCUL TOTAL EN TEMPS RÉEL ──
document.querySelectorAll('.grade-inp').forEach(function(inp) {
    inp.addEventListener('input', function() {
        const sid = this.dataset.sid;
        let total = 0;
        document.querySelectorAll('[data-sid="' + sid + '"]').forEach(function(i) {
            const v = parseFloat(i.value);
            if (!isNaN(v) && i.value !== '') total += v;
        });
        const cell = document.getElementById('row_' + sid);
        if (cell) cell.textContent = total > 0 ? total.toFixed(1) : '-';
    });

    // ── VALIDATION DES BORNES ──
    inp.addEventListener('blur', function() {
        const max = parseInt(this.getAttribute('max'));
        const val = parseFloat(this.value);
        if (val > max) {
            this.value = max;
            this.style.borderColor = '#ef4444';
            setTimeout(() => { this.style.borderColor = ''; }, 1000);
        } else {
            this.style.borderColor = '';
        }
    });
});
</script>

<?php include_once("footer.php"); ?>