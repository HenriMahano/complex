<?php
session_start();
require_once("permission.php");
protectPage(['Cyber_IT', 'DE']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");

$gradeObj  = new Grade();
$classObj  = new classes();

$allClasses = $classObj->fetchAllclasses();

$selected_class = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;

$courses = [];
if ($selected_class > 0) {
    $courses = $gradeObj->getCoursesByClass($selected_class);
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
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
}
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
    min-width: 200px;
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

/* ── CARD ── */
.card-pro {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin: 0 16px 24px;
    transition: var(--transition);
}
.card-pro:hover { box-shadow: var(--shadow-lg); }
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
.card-head h2 i { color: var(--accent); }

/* ── TABLE ── */
.table-container { padding: 0 4px 4px 4px; overflow-x: auto; }
.table-pro {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.table-pro thead {
    background: var(--primary);
}
.table-pro thead th {
    padding: 12px 16px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
}
.table-pro thead th.text-center { text-align: center; }
.table-pro tbody tr {
    border-bottom: 1px solid var(--border);
    transition: var(--transition);
}
.table-pro tbody tr:hover { background: #f8fafc; }
.table-pro tbody tr:last-child { border-bottom: none; }
.table-pro tbody td {
    padding: 10px 16px;
    vertical-align: middle;
}
.table-pro tbody td.text-center { text-align: center; }
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
}
.empty-state i {
    font-size: 48px;
    display: block;
    margin-bottom: 12px;
    opacity: 0.3;
}
.empty-state h4 { color: var(--text); margin-bottom: 4px; }
.badge-max-p { background: #dbeafe; color: #1d4ed8; padding: 2px 10px; border-radius: 30px; font-weight: 700; }
.badge-max-e { background: #fef3c7; color: #92400e; padding: 2px 10px; border-radius: 30px; font-weight: 700; }
.badge-max-s { background: #d1fae5; color: #065f46; padding: 2px 10px; border-radius: 30px; font-weight: 700; }

/* ── MODAL ── */
.modal-content {
    border-radius: var(--radius);
    border: none;
    box-shadow: 0 24px 80px rgba(0,0,0,0.2);
}
.modal-header {
    border-bottom: 2px solid var(--border);
    padding: 20px 28px;
    background: #fafbfc;
    border-radius: var(--radius) var(--radius) 0 0;
}
.modal-header h4 {
    font-weight: 700;
    color: var(--text);
}
.modal-body { padding: 28px; }
.modal-body .form-group { margin-bottom: 16px; }
.modal-body .form-group label {
    font-weight: 600;
    font-size: 13px;
    color: var(--text);
    display: block;
    margin-bottom: 4px;
}
.modal-body .form-group .form-control {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 14px;
    transition: var(--transition);
}
.modal-body .form-group .form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.modal-footer {
    border-top: 2px solid var(--border);
    padding: 16px 28px;
    background: #fafbfc;
    border-radius: 0 0 var(--radius) var(--radius);
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .page-header { padding: 20px; margin: 0 8px 20px; flex-direction: column; align-items: stretch; }
    .filter-card { padding: 16px; margin: 0 8px 16px; }
    .filter-row { flex-direction: column; }
    .filter-group { min-width: 100%; }
    .card-pro { margin: 0 8px 16px; }
    .card-head { flex-wrap: wrap; gap: 8px; }
    .card-head .btn-pro { width: 100%; justify-content: center; }
}
@media (max-width: 480px) {
    .page-header h1 { font-size: 18px; }
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    .table-pro { font-size: 12px; }
    .table-pro thead th, .table-pro tbody td { padding: 6px 8px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-book"></i>
            </div>
            <div>
                <h1>Gestion des Matières</h1>
                <div class="subtitle">
                    <i class="fa fa-graduation-cap" style="margin-right:6px;"></i>
                    Configuration du système de notation
                </div>
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <?php if ($selected_class > 0): ?>
            <button class="btn-pro btn-primary" data-toggle="modal" data-target="#addCourseModal">
                <i class="fa fa-plus"></i> Ajouter une matière
            </button>
            <?php endif; ?>
        </div>
    </div>

    <?php include_once("alerts.php"); ?>

    <!-- ═══════ FILTRE ═══════ -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fa fa-sliders-h"></i> Sélectionner une classe
        </div>
        <form method="GET" action="matieres.php" class="filter-row">
            <div class="filter-group">
                <label><i class="fa fa-graduation-cap"></i> Classe</label>
                <select name="class_id" onchange="this.form.submit()" required>
                    <option value="">— Choisir une classe —</option>
                    <?php foreach ($allClasses as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selected_class == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['class'].' — '.$c['option_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group" style="flex:0 0 auto;">
                <?php if ($selected_class > 0): ?>
                <a href="points.php?class_id=<?= $selected_class ?>" class="btn-pro btn-success" style="text-decoration:none;">
                    <i class="fa fa-arrow-right"></i> Saisir les points
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if ($selected_class > 0): ?>

    <!-- ═══════ TABLEAU ═══════ -->
    <div class="card-pro">
        <div class="card-head">
            <h2><i class="fa fa-list"></i> Matières de la classe</h2>
            <span style="font-size:12px;color:var(--text-muted);font-weight:600;">
                <?= count($courses) ?> matière(s)
            </span>
        </div>

        <div class="table-container">
            <?php if (empty($courses)): ?>
                <div class="empty-state">
                    <i class="fa fa-inbox"></i>
                    <h4>Aucune matière enregistrée</h4>
                    <p>Commencez par ajouter une matière pour cette classe.</p>
                </div>
            <?php else: ?>
            <table class="table-pro" id="courseTable">
                <thead>
                    <tr>
                        <th style="width:40px;">#</th>
                        <th style="width:60px;">Ordre</th>
                        <th>Matière</th>
                        <th style="width:80px;">Code</th>
                        <th class="text-center" style="width:110px;">Max/Période</th>
                        <th class="text-center" style="width:110px;">Max Examen</th>
                        <th class="text-center" style="width:110px;">Max Semestre</th>
                        <th class="text-center" style="width:80px;">Coef.</th>
                        <th class="text-center" style="width:130px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $i => $c): 
                        $mp = (int)$c['max_periode'];
                        $me = $mp * 2;
                        $ms = $mp + $mp + $me;
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= (int)$c['ordre'] ?></td>
                        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                        <td><code style="background:#f1f5f9;padding:2px 8px;border-radius:4px;"><?= htmlspecialchars($c['code']) ?></code></td>
                        <td class="text-center"><span class="badge-max-p">/<?= $mp ?></span></td>
                        <td class="text-center"><span class="badge-max-e">/<?= $me ?></span></td>
                        <td class="text-center"><span class="badge-max-s">/<?= $ms ?></span></td>
                        <td class="text-center"><strong><?= (int)$c['coefficient'] ?></strong></td>
                        <td class="text-center">
                            <div style="display:flex;gap:4px;justify-content:center;">
                                <a href="editcourse.php?id=<?= $c['id'] ?>&class_id=<?= $selected_class ?>"
                                   class="btn-pro btn-warning" style="padding:4px 10px;font-size:12px;border-radius:6px;color:#fff;">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="gradeprocess.php?req=delcourse&id=<?= $c['id'] ?>&class_id=<?= $selected_class ?>"
                                   class="btn-pro btn-danger" style="padding:4px 10px;font-size:12px;border-radius:6px;color:#fff;"
                                   onclick="return confirmer(event,this,'Supprimer cette matière ?','Toutes les notes associées seront perdues.','warning')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <?php endif; ?>

</div>
</div>

<!-- ═══════ MODAL AJOUT ═══════ -->
<div class="modal fade" id="addCourseModal" tabindex="-1" role="dialog">
<div class="modal-dialog modal-dialog-centered" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h4><i class="fa fa-plus-circle" style="color:var(--accent);margin-right:10px;"></i>Ajouter une matière</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>

    <form action="gradeprocess.php" method="POST">
        <input type="hidden" name="class_id" value="<?= $selected_class ?>">

        <div class="modal-body">
            <div class="form-group">
                <label>Nom de la matière *</label>
                <input type="text" name="name" class="form-control" placeholder="Ex: Mathématiques" required>
            </div>

            <div class="form-group">
                <label>Code *</label>
                <input type="text" name="code" class="form-control" placeholder="Ex: MATH" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Max période *</label>
                        <input type="number" name="max_periode" class="form-control" value="10" min="1" max="100" required>
                        <small class="text-muted">Examen = 2 × ce max</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Coefficient</label>
                        <input type="number" name="coefficient" class="form-control" value="1" min="1" max="10" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Ordre d'affichage</label>
                <input type="number" name="ordre" class="form-control" value="<?= count($courses) + 1 ?>" min="1">
                <small class="text-muted">Détermine l'ordre dans le bulletin</small>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-pro btn-outline" data-dismiss="modal">
                <i class="fa fa-times"></i> Annuler
            </button>
            <button type="submit" name="addCourse" class="btn-pro btn-success">
                <i class="fa fa-check"></i> Enregistrer
            </button>
        </div>
    </form>

</div>
</div>
</div>

<script>
$(document).ready(function() {
    const table = $('#courseTable');
    if (table.find('tbody tr td').length > 1 && table.find('tbody tr').length > 1) {
        table.DataTable({
            pageLength: 10,
            ordering: true,
            responsive: true,
            language: {
                emptyTable: "Aucune matière enregistrée",
                search: "Recherche :",
                lengthMenu: "Afficher _MENU_",
                info: "Affichage _START_ à _END_ sur _TOTAL_",
                paginate: {
                    first: "Premier",
                    last: "Dernier",
                    next: "Suivant",
                    previous: "Précédent"
                }
            },
            columnDefs: [
                { orderable: false, targets: [0, 8] }
            ]
        });
    }
});

function confirmer(e, element, title, message, icon) {
    e.preventDefault();
    Swal.fire({
        title: title,
        text: message,
        icon: icon || 'warning',
        showCancelButton: true,
        confirmButtonText: "Oui, supprimer",
        cancelButtonText: "Annuler",
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#64748b"
    }).then((r) => {
        if (r.isConfirmed) window.location.href = element.href;
    });
    return false;
}
</script>

<?php include_once("footer.php"); ?>