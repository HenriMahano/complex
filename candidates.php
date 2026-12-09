<?php
session_start();
require_once("permission.php");
protectPage(['DD','DE','Prefet']);
require_once("session_check.php");
require_once("config.php");

$pdo = new PDO(DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$year = $pdo->query("SELECT id,year FROM year_tb WHERE active=1 LIMIT 1")->fetch();
if (!$year) die("Aucune année scolaire active.");
$year_id = $year['id'];

// ── Session élection ──
$session = $pdo->prepare("SELECT * FROM election_sessions_tb WHERE year_id=? LIMIT 1");
$session->execute([$year_id]);
$elSession = $session->fetch();

// ══════════════════════════════════════════════════════
// ACTIONS POST
// ══════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'toggle_session') {
        if (!$elSession) {
            $pdo->prepare("INSERT INTO election_sessions_tb (year_id,is_open) VALUES (?,1)")->execute([$year_id]);
        } else {
            $newState = $elSession['is_open'] ? 0 : 1;
            $pdo->prepare("UPDATE election_sessions_tb SET is_open=? WHERE id=?")->execute([$newState, $elSession['id']]);
        }
        header("Location: candidates?msg=Statut mis à jour"); exit;
    }

    if ($act === 'add_candidate') {
        $student_id = (int)$_POST['student_id'];
        $post       = $_POST['post'];
        $class_id   = ($post === 'chef_classe') ? (int)$_POST['class_id'] : null;
        $slogan     = trim($_POST['slogan'] ?? '');

        if (!in_array($post, ['chef_classe','commandant'])) {
            header("Location: candidates?error=Poste invalide"); exit;
        }
        if ($post === 'chef_classe' && !$class_id) {
            header("Location: candidates?error=Sélectionnez une classe pour ce poste"); exit;
        }

        $photoStmt = $pdo->prepare("SELECT image FROM student_tb WHERE id=?");
        $photoStmt->execute([$student_id]);
        $photoRow = $photoStmt->fetch();
        $photo = $photoRow['image'] ?? null;

        try {
            $pdo->prepare("INSERT INTO election_candidates_tb (year_id,student_id,post,class_id,photo,slogan)
                           VALUES (?,?,?,?,?,?)")
                ->execute([$year_id, $student_id, $post, $class_id, $photo, $slogan ?: null]);
            header("Location: candidates?msg=Candidat ajouté"); exit;
        } catch (Exception $e) {
            header("Location: candidates?error=Ce candidat existe déjà pour ce poste"); exit;
        }
    }

    if ($act === 'delete_candidate') {
        $id = (int)$_POST['candidate_id'];
        $pdo->prepare("DELETE FROM election_candidates_tb WHERE id=? AND year_id=?")->execute([$id, $year_id]);
        header("Location: candidates?msg=Candidat retiré"); exit;
    }
}

// ══════════════════════════════════════════════════════
// DONNÉES
// ══════════════════════════════════════════════════════
$session->execute([$year_id]);
$elSession = $session->fetch();

$cmdList = $pdo->prepare("
    SELECT ec.id, ec.slogan, ec.photo,
           s.fname, s.lname, s.sname, s.matricule, s.id AS student_id
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    WHERE ec.post='commandant' AND ec.year_id=?
    ORDER BY s.fname
");
$cmdList->execute([$year_id]);
$commandants = $cmdList->fetchAll();

$chefList = $pdo->prepare("
    SELECT ec.id, ec.slogan, ec.photo, ec.class_id,
           s.fname, s.lname, s.sname, s.matricule,
           c.class, o.options
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    LEFT JOIN class_tb c ON c.id=ec.class_id
    LEFT JOIN option_tb o ON o.id=c.option_id
    WHERE ec.post='chef_classe' AND ec.year_id=?
    ORDER BY c.class, o.options, s.fname
");
$chefList->execute([$year_id]);
$chefs = $chefList->fetchAll();

// ── Récupérer les élèves avec leur photo ──
$stuList = $pdo->prepare("
    SELECT s.id, s.fname, s.lname, s.sname, s.matricule, s.image
    FROM student_tb s
    JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
    JOIN year_tb y ON y.id=se.year_id AND y.active=1
    ORDER BY s.fname, s.lname
");
$stuList->execute();
$students = $stuList->fetchAll();

$clsList = $pdo->query("SELECT c.id, c.class, o.options FROM class_tb c LEFT JOIN option_tb o ON o.id=c.option_id ORDER BY c.class, o.options");
$classes = $clsList->fetchAll();

include_once("head.php");
include_once("nav.php");
?>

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
    --gold-light: #fbbf24;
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
    color: var(--gold-light);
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
.header-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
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
    white-space: nowrap;
}
.btn-pro i { font-size: 14px; }
.btn-pro:hover { transform: translateY(-2px); }

.btn-primary {
    background: var(--accent-gradient);
    color: #fff;
    box-shadow: 0 4px 16px rgba(37,99,235,0.25);
}
.btn-primary:hover {
    box-shadow: 0 8px 30px rgba(37,99,235,0.35);
    color: #fff;
}

.btn-gold {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    box-shadow: 0 4px 16px rgba(245,158,11,0.25);
}
.btn-gold:hover {
    box-shadow: 0 8px 30px rgba(245,158,11,0.35);
    color: #fff;
}

.btn-danger {
    background: #fef2f2;
    color: var(--danger);
    border: 1px solid #fecaca;
    padding: 6px 12px;
    font-size: 12px;
}
.btn-danger:hover {
    background: #fee2e2;
    transform: translateY(-1px);
}

.btn-open {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #86efac;
}
.btn-open:hover { background: #d1fae5; }

.btn-close {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
}
.btn-close:hover { background: #fde68a; }

/* ── CARDS ── */
.card-pro {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin: 0 16px 24px;
    transition: var(--transition);
}
.card-pro:hover {
    box-shadow: var(--shadow-lg);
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
    font-size: 13px;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.card-head h2 i { font-size: 16px; }
.card-head .count-badge {
    background: var(--surface);
    color: var(--text-muted);
    padding: 2px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

/* ── STATUT SCRUTIN ── */
.status-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    flex-wrap: wrap;
    gap: 12px;
}
.status-info {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    font-weight: 600;
    color: var(--text);
}
.status-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    display: inline-block;
    animation: pulse-dot 2s infinite;
}
.status-dot.open {
    background: var(--success);
    box-shadow: 0 0 0 4px rgba(16,185,129,0.15);
}
.status-dot.closed {
    background: var(--danger);
    box-shadow: 0 0 0 4px rgba(239,68,68,0.15);
}
@keyframes pulse-dot {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}
.status-label {
    font-weight: 700;
}
.status-label.open { color: var(--success); }
.status-label.closed { color: var(--danger); }

/* ── TABLEAU ── */
.cand-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.cand-table thead {
    background: var(--primary);
}
.cand-table thead th {
    padding: 12px 16px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
}
.cand-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: var(--transition);
}
.cand-table tbody tr:hover {
    background: #f8fafc;
}
.cand-table tbody tr:last-child {
    border-bottom: none;
}
.cand-table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
}
.cand-photo {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border);
    background: var(--surface);
}
.cand-name {
    font-weight: 600;
    color: var(--text);
}
.cand-matricule {
    font-family: 'Courier New', monospace;
    font-size: 12px;
    color: var(--text-muted);
}
.cand-slogan {
    font-style: italic;
    color: #888;
    font-size: 12px;
    max-width: 180px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.empty-row td {
    padding: 40px 20px;
    text-align: center;
    color: var(--text-muted);
}
.empty-row i {
    font-size: 32px;
    display: block;
    margin-bottom: 8px;
    opacity: 0.3;
}

/* ── ALERTS ── */
.alert {
    padding: 14px 20px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    margin: 0 16px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #86efac;
}
.alert-error {
    background: #fef2f2;
    color: var(--danger);
    border: 1px solid #fecaca;
}
.alert i { font-size: 16px; }

/* ── MODAL ── */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15,23,42,0.50);
    backdrop-filter: blur(6px);
    align-items: center;
    justify-content: center;
}
.modal-overlay.active { display: flex; }
.modal-box {
    background: #fff;
    border-radius: var(--radius);
    max-width: 580px;
    width: 95%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 24px 80px rgba(0,0,0,0.25);
    animation: modalSlide 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes modalSlide {
    from { transform: translateY(30px) scale(0.97); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}
.modal-header {
    padding: 20px 28px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fafbfc;
    border-radius: var(--radius) var(--radius) 0 0;
}
.modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-header h3 i { color: var(--accent); }
.modal-close {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: var(--surface);
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    color: var(--text-muted);
}
.modal-close:hover {
    background: var(--border);
    color: var(--text);
}
.modal-body {
    padding: 28px;
}
.modal-body .form-group {
    margin-bottom: 18px;
}
.modal-body .form-group:last-child {
    margin-bottom: 0;
}
.modal-body .form-group label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    margin-bottom: 5px;
}
.modal-body .form-group label .optional {
    font-weight: 400;
    text-transform: none;
    color: var(--text-muted);
}
.modal-body .form-group .field-ctrl {
    width: 100%;
    padding: 11px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 14px;
    color: var(--text);
    background: #fff;
    outline: none;
    transition: var(--transition);
    box-sizing: border-box;
}
.modal-body .form-group .field-ctrl:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
}
.modal-body .form-group select.field-ctrl {
    appearance: none;
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
}
.modal-footer {
    padding: 16px 28px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background: #fafbfc;
    border-radius: 0 0 var(--radius) var(--radius);
}
.modal-footer .btn-cancel {
    padding: 10px 24px;
    background: var(--surface);
    color: var(--text-muted);
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
}
.modal-footer .btn-cancel:hover {
    background: var(--border);
    color: var(--text);
}
.modal-footer .btn-submit {
    padding: 10px 28px;
    background: var(--accent-gradient);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: 0 4px 16px rgba(37,99,235,0.20);
}
.modal-footer .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(37,99,235,0.30);
}

/* ── SEARCH SELECT ── */
.search-select-wrap {
    position: relative;
}
.search-select-wrap .field-ctrl {
    width: 100%;
    padding: 11px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 14px;
    color: var(--text);
    background: #fff;
    outline: none;
    transition: var(--transition);
    box-sizing: border-box;
}
.search-select-wrap .field-ctrl:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
}
.search-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 100;
    background: #fff;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    max-height: 220px;
    overflow-y: auto;
    display: none;
    box-shadow: 0 12px 40px rgba(0,0,0,0.12);
    margin-top: 4px;
}
.search-select-dropdown.show { display: block; }
.search-select-dropdown .option-item {
    padding: 10px 14px;
    cursor: pointer;
    font-size: 13px;
    border-bottom: 1px solid #f5f5f5;
    transition: var(--transition);
}
.search-select-dropdown .option-item:hover,
.search-select-dropdown .option-item.highlight {
    background: #eff6ff;
    color: var(--accent);
}
.search-select-dropdown .option-item:last-child { border-bottom: none; }
.search-select-dropdown .no-result {
    padding: 14px;
    text-align: center;
    color: var(--text-muted);
    font-size: 13px;
}
.selected-display {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 5px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.selected-display .selected-value {
    color: var(--success);
    font-weight: 600;
}

/* ── IMAGE PRÉVISUALISATION ── */
.student-preview {
    display: none;
    align-items: center;
    gap: 16px;
    padding: 12px 16px;
    background: #f8fafc;
    border-radius: var(--radius-sm);
    border: 2px solid var(--border);
    margin-top: 8px;
    animation: fadeIn 0.3s ease;
}
.student-preview.visible {
    display: flex;
}
.student-preview .preview-photo {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--accent);
    background: var(--surface);
}
.student-preview .preview-info {
    flex: 1;
}
.student-preview .preview-info .name {
    font-weight: 700;
    color: var(--text);
    font-size: 14px;
}
.student-preview .preview-info .matricule {
    font-size: 12px;
    color: var(--text-muted);
    font-family: monospace;
}
.student-preview .preview-check {
    color: var(--success);
    font-size: 24px;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .page-header {
        padding: 20px;
        margin: 0 8px 20px;
        flex-direction: column;
        align-items: stretch;
    }
    .page-header-left { flex-wrap: wrap; }
    .header-actions { width: 100%; }
    .header-actions .btn-pro { flex: 1; justify-content: center; }
    .card-pro { margin: 0 8px 16px; }
    .card-head { flex-wrap: wrap; gap: 8px; }
    .cand-table { font-size: 12px; }
    .cand-table thead th,
    .cand-table tbody td { padding: 8px 10px; }
    .cand-photo { width: 32px; height: 32px; }
    .cand-slogan { max-width: 80px; }
    .modal-box { width: 98%; }
    .modal-body { padding: 20px; }
    .modal-footer { flex-wrap: wrap; }
    .modal-footer .btn-cancel,
    .modal-footer .btn-submit { flex: 1; justify-content: center; }
}
@media (max-width: 480px) {
    .page-header h1 { font-size: 18px; }
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    .cand-table { font-size: 11px; }
    .cand-table thead th,
    .cand-table tbody td { padding: 6px 8px; }
    .cand-photo { width: 28px; height: 28px; }
    .status-banner { flex-direction: column; align-items: flex-start; }
    .student-preview { flex-wrap: wrap; }
    .student-preview .preview-photo { width: 44px; height: 44px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-gavel"></i>
            </div>
            <div>
                <h1>Gestion des élections</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Année scolaire <strong><?= htmlspecialchars($year['year']) ?></strong>
                    &bull; <i class="fa fa-users"></i> <?= count($commandants) + count($chefs) ?> candidat(s)
                </div>
            </div>
        </div>
        <div class="header-actions">
            <?php if (hasRoleBtn(['DD'])): ?>
            <button class="btn-pro btn-gold" onclick="openModal()">
                <i class="fa fa-plus-circle"></i> Ajouter un candidat
            </button>
            <?php endif; ?>
            <a href="results" class="btn-pro btn-primary">
                <i class="fa fa-bar-chart"></i> Résultats
            </a>
        </div>
    </div>

    <div class="px-3 px-md-4">

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <!-- ── STATUT DU SCRUTIN ── -->
        <div class="card-pro">
            <div class="card-head">
                <h2><i class="fa fa-info-circle" style="color:var(--accent);"></i> Statut du scrutin</h2>
            </div>
            <div class="status-banner">
                <div class="status-info">
                    <span class="status-dot <?= ($elSession && $elSession['is_open']) ? 'open' : 'closed' ?>"></span>
                    <?php if (!$elSession): ?>
                        <span>Scrutin <span class="status-label" style="color:var(--text-muted);">non démarré</span></span>
                    <?php elseif ($elSession['is_open']): ?>
                        <span>Scrutin <span class="status-label open">ouvert</span> — les élèves peuvent voter</span>
                    <?php else: ?>
                        <span>Scrutin <span class="status-label closed">fermé</span></span>
                    <?php endif; ?>
                </div>
                <?php if (hasRoleBtn(['Prefet'])): ?>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="action" value="toggle_session">
                        <button type="submit" class="btn-pro <?= ($elSession && $elSession['is_open']) ? 'btn-close' : 'btn-open' ?>">
                            <i class="fa fa-<?= ($elSession && $elSession['is_open']) ? 'lock' : 'unlock' ?>"></i>
                            <?= ($elSession && $elSession['is_open']) ? 'Fermer le scrutin' : 'Ouvrir le scrutin' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── CANDIDATS COMMANDANT ── -->
        <div class="card-pro">
            <div class="card-head">
                <h2><i class="fa fa-trophy" style="color:var(--gold);"></i> Candidats — Commandant des élèves</h2>
                <span class="count-badge"><?= count($commandants) ?> candidat(s)</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="cand-table">
                    <thead>
                        <tr>
                            <th style="width:50px;">Photo</th>
                            <th>Nom</th>
                            <th>Matricule</th>
                            <th>Slogan</th>
                            <th style="text-align:center;width:80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($commandants)): ?>
                            <tr><td colspan="5" class="empty-row">
                                <i class="fa fa-inbox"></i>
                                Aucun candidat enregistré
                            </td></tr>
                        <?php else: foreach ($commandants as $c): ?>
                            <tr>
                                <td>
                                    <img class="cand-photo" 
                                         src="images/student/<?= htmlspecialchars($c['photo'] ?? 'default.png') ?>"
                                         onerror="this.src='images/user/user.png'"
                                         alt="<?= htmlspecialchars($c['fname']) ?>">
                                </td>
                                <td class="cand-name"><?= htmlspecialchars(strtoupper($c['fname']).' '.$c['lname']) ?></td>
                                <td class="cand-matricule"><?= htmlspecialchars($c['matricule']) ?></td>
                                <td class="cand-slogan"><?= htmlspecialchars($c['slogan'] ?? '—') ?></td>
                                <td style="text-align:center;">
                                    <?php if (hasRoleBtn(['DE'])): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete_candidate">
                                            <input type="hidden" name="candidate_id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="btn-pro btn-danger"
                                                    onclick="return confirm('Confirmer le retrait de ce candidat ?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ── CANDIDATS CHEFS DE CLASSE ── -->
        <div class="card-pro">
            <div class="card-head">
                <h2><i class="fa fa-graduation-cap" style="color:var(--accent);"></i> Candidats — Chefs de classe</h2>
                <span class="count-badge"><?= count($chefs) ?> candidat(s)</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="cand-table">
                    <thead>
                        <tr>
                            <th style="width:50px;">Photo</th>
                            <th>Nom</th>
                            <th>Matricule</th>
                            <th>Classe</th>
                            <th>Slogan</th>
                            <th style="text-align:center;width:80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($chefs)): ?>
                            <tr><td colspan="6" class="empty-row">
                                <i class="fa fa-inbox"></i>
                                Aucun candidat enregistré
                            </td></tr>
                        <?php else: foreach ($chefs as $c): ?>
                            <tr>
                                <td>
                                    <img class="cand-photo" 
                                         src="images/student/<?= htmlspecialchars($c['photo'] ?? 'default.png') ?>"
                                         onerror="this.src='images/user/user.png'"
                                         alt="<?= htmlspecialchars($c['fname']) ?>">
                                </td>
                                <td class="cand-name"><?= htmlspecialchars(strtoupper($c['fname']).' '.$c['lname']) ?></td>
                                <td class="cand-matricule"><?= htmlspecialchars($c['matricule']) ?></td>
                                <td><?= htmlspecialchars($c['class'].' '.($c['options'] ?? '')) ?></td>
                                <td class="cand-slogan"><?= htmlspecialchars($c['slogan'] ?? '—') ?></td>
                                <td style="text-align:center;">
                                    <?php if (hasRoleBtn(['DE'])): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete_candidate">
                                            <input type="hidden" name="candidate_id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="btn-pro btn-danger"
                                                    onclick="return confirm('Confirmer le retrait de ce candidat ?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</div>

<!-- ══════════════════════════════════════════════════════════ -->
<!-- MODAL AJOUT CANDIDAT AVEC PRÉVISUALISATION IMAGE          -->
<!-- ══════════════════════════════════════════════════════════ -->
<div class="modal-overlay" id="candidateModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa fa-user-plus"></i> Ajouter un candidat</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" id="candidateForm">
            <input type="hidden" name="action" value="add_candidate">
            <input type="hidden" name="post" id="postHidden" value="commandant">
            
            <div class="modal-body">
                <!-- Poste -->
                <div class="form-group">
                    <label>Poste *</label>
                    <select name="post" class="field-ctrl" id="postSelect" onchange="toggleClassField()" required>
                        <option value="commandant">🏅 Commandant des élèves</option>
                        <option value="chef_classe">📋 Chef de classe</option>
                    </select>
                </div>

                <!-- Élève -->
                <div class="form-group">
                    <label>Élève candidat *</label>
                    <div class="search-select-wrap">
                        <input type="text" class="field-ctrl" id="studentSearch" 
                               placeholder="Rechercher par nom ou matricule..." 
                               oninput="filterStudents(this.value)" 
                               autocomplete="off">
                        <input type="hidden" name="student_id" id="studentIdHidden" value="">
                        <div class="search-select-dropdown" id="studentDropdown">
                            <?php foreach ($students as $s): ?>
                                <div class="option-item" data-id="<?= $s['id'] ?>" data-image="<?= htmlspecialchars($s['image'] ?? '') ?>"
                                     onclick="selectStudent('<?= $s['id'] ?>', '<?= htmlspecialchars($s['matricule'].' — '.strtoupper($s['fname']).' '.$s['lname']) ?>', '<?= htmlspecialchars($s['image'] ?? '') ?>')">
                                    <?php if (!empty($s['image']) && file_exists('images/student/' . $s['image'])): ?>
                                        <img src="images/student/<?= htmlspecialchars($s['image']) ?>" 
                                             style="width:28px;height:28px;border-radius:50%;object-fit:cover;vertical-align:middle;margin-right:10px;border:2px solid #e2e8f0;"
                                             onerror="this.style.display='none'">
                                    <?php else: ?>
                                        <span style="display:inline-block;width:28px;height:28px;border-radius:50%;background:#e2e8f0;vertical-align:middle;margin-right:10px;text-align:center;line-height:28px;font-size:12px;color:#64748b;">
                                            <i class="fa fa-user"></i>
                                        </span>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($s['matricule'].' — '.strtoupper($s['fname']).' '.$s['lname']) ?>
                                </div>
                            <?php endforeach; ?>
                            <div class="no-result" style="display:none;">Aucun élève trouvé</div>
                        </div>
                    </div>
                    
                    <!-- Prévisualisation de l'élève sélectionné -->
                    <div class="student-preview" id="studentPreview">
                        <img class="preview-photo" id="previewPhoto" src="" alt="Photo">
                        <div class="preview-info">
                            <div class="name" id="previewName">—</div>
                            <div class="matricule" id="previewMatricule">—</div>
                        </div>
                        <span class="preview-check">✅</span>
                    </div>
                    
                    <div class="selected-display" id="selectedStudentDisplay"></div>
                </div>

                <!-- Classe -->
                <div class="form-group" id="classGroup" style="display:none;">
                    <label>Classe du poste *</label>
                    <div class="search-select-wrap">
                        <input type="text" class="field-ctrl" id="classSearch" 
                               placeholder="Rechercher une classe..." 
                               oninput="filterClasses(this.value)" 
                               autocomplete="off">
                        <input type="hidden" name="class_id" id="classIdHidden" value="">
                        <div class="search-select-dropdown" id="classDropdown">
                            <?php foreach ($classes as $cl): ?>
                                <div class="option-item" data-id="<?= $cl['id'] ?>" 
                                     onclick="selectClass('<?= $cl['id'] ?>', '<?= htmlspecialchars($cl['class'].' '.($cl['options'] ?? '')) ?>')">
                                    <?= htmlspecialchars($cl['class'].' '.($cl['options'] ?? '')) ?>
                                </div>
                            <?php endforeach; ?>
                            <div class="no-result" style="display:none;">Aucune classe trouvée</div>
                        </div>
                    </div>
                    <div class="selected-display" id="selectedClassDisplay"></div>
                </div>

                <!-- Slogan -->
                <div class="form-group" style="margin-bottom:0;">
                    <label>Slogan <span class="optional">(optionnel)</span></label>
                    <input type="text" name="slogan" class="field-ctrl" 
                           placeholder="Ex: Ensemble pour un avenir meilleur" 
                           maxlength="255">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">
                    <i class="fa fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn-submit">
                    <i class="fa fa-check"></i> Ajouter le candidat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ══════════════════════════════════════════════════════════
// MODAL
// ══════════════════════════════════════════════════════════
function openModal() {
    const modal = document.getElementById('candidateModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Réinitialiser les champs
    document.getElementById('studentSearch').value = '';
    document.getElementById('studentIdHidden').value = '';
    document.getElementById('selectedStudentDisplay').innerHTML = '';
    document.getElementById('classSearch').value = '';
    document.getElementById('classIdHidden').value = '';
    document.getElementById('selectedClassDisplay').innerHTML = '';
    
    // Cacher la prévisualisation
    document.getElementById('studentPreview').classList.remove('visible');
    
    document.getElementById('candidateForm').reset();
    toggleClassField();
    showAllOptions('studentDropdown');
    showAllOptions('classDropdown');
    
    setTimeout(() => {
        document.getElementById('studentSearch').focus();
    }, 200);
}

function closeModal() {
    const modal = document.getElementById('candidateModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Fermer en cliquant sur l'overlay
document.getElementById('candidateModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Fermer avec Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

// ══════════════════════════════════════════════════════════
// TOGGLE CLASSE FIELD
// ══════════════════════════════════════════════════════════
function toggleClassField() {
    const post = document.getElementById('postSelect').value;
    const classGroup = document.getElementById('classGroup');
    const hiddenPost = document.getElementById('postHidden');
    hiddenPost.value = post;
    
    if (post === 'chef_classe') {
        classGroup.style.display = 'block';
        classGroup.style.animation = 'fadeIn 0.3s ease';
    } else {
        classGroup.style.display = 'none';
    }
}

// ══════════════════════════════════════════════════════════
// STUDENT SEARCH
// ══════════════════════════════════════════════════════════
function filterStudents(query) {
    const dropdown = document.getElementById('studentDropdown');
    const items = dropdown.querySelectorAll('.option-item');
    const noResult = dropdown.querySelector('.no-result');
    let visibleCount = 0;
    
    query = query.toLowerCase().trim();
    
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(query) || query === '') {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    if (visibleCount === 0 && query !== '') {
        noResult.style.display = 'block';
        noResult.textContent = 'Aucun élève trouvé pour "' + query + '"';
    } else {
        noResult.style.display = 'none';
    }
    
    dropdown.classList.add('show');
}

function selectStudent(id, label, image) {
    document.getElementById('studentIdHidden').value = id;
    document.getElementById('studentSearch').value = label;

    document.getElementById('studentDropdown').classList.remove('show');
    
    // ── AFFICHER LA PRÉVISUALISATION AVEC L'IMAGE ──
    const preview = document.getElementById('studentPreview');
    const previewPhoto = document.getElementById('previewPhoto');
    const previewName = document.getElementById('previewName');
    const previewMatricule = document.getElementById('previewMatricule');
    
    // Définir la photo
    if (image && image !== '') {
        previewPhoto.src = 'images/student/' + image;
        previewPhoto.onerror = function() {
            this.src = 'images/user/user.png';
        };
    } else {
        previewPhoto.src = 'images/user/user.png';
    }
    
    // Définir le nom et matricule
    const parts = label.split(' — ');
    previewName.textContent = parts[1] || label;
    previewMatricule.textContent = parts[0] || '';
    
    // Afficher la prévisualisation
    preview.classList.add('visible');
}

function showAllOptions(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    const items = dropdown.querySelectorAll('.option-item');
    const noResult = dropdown.querySelector('.no-result');
    items.forEach(item => item.style.display = 'block');
    noResult.style.display = 'none';
}

// ══════════════════════════════════════════════════════════
// CLASS SEARCH
// ══════════════════════════════════════════════════════════
function filterClasses(query) {
    const dropdown = document.getElementById('classDropdown');
    const items = dropdown.querySelectorAll('.option-item');
    const noResult = dropdown.querySelector('.no-result');
    let visibleCount = 0;
    
    query = query.toLowerCase().trim();
    
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(query) || query === '') {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    if (visibleCount === 0 && query !== '') {
        noResult.style.display = 'block';
        noResult.textContent = 'Aucune classe trouvée pour "' + query + '"';
    } else {
        noResult.style.display = 'none';
    }
    
    dropdown.classList.add('show');
}

function selectClass(id, label) {
    document.getElementById('classIdHidden').value = id;
    document.getElementById('classSearch').value = label;
   
    document.getElementById('classDropdown').classList.remove('show');
}

// ══════════════════════════════════════════════════════════
// FERMER LES DROPDOWNS EN CLIQUANT AILLEURS
// ══════════════════════════════════════════════════════════
document.addEventListener('click', function(e) {
    if (!e.target.closest('.search-select-wrap')) {
        document.querySelectorAll('.search-select-dropdown').forEach(d => d.classList.remove('show'));
    }
});

// ══════════════════════════════════════════════════════════
// VALIDATION FORMULAIRE
// ══════════════════════════════════════════════════════════
document.getElementById('candidateForm').addEventListener('submit', function(e) {
    const studentId = document.getElementById('studentIdHidden').value;
    if (!studentId) {
        e.preventDefault();
        alert('Veuillez sélectionner un élève.');
        document.getElementById('studentSearch').focus();
        return;
    }
    
    const post = document.getElementById('postSelect').value;
    if (post === 'chef_classe') {
        const classId = document.getElementById('classIdHidden').value;
        if (!classId) {
            e.preventDefault();
            alert('Veuillez sélectionner une classe.');
            document.getElementById('classSearch').focus();
            return;
        }
    }
});

// ── Animation d'apparition ──
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);
</script>

<?php include_once("footer.php"); ?>