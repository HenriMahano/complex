<?php

session_start();
require_once("permission.php");
protectPage(['Prefet','DE']);
require_once("config.php");
require_once("session_check.php");
include_once("head.php");

$classObj  = new classes();
$optionObj = new option();
$yearObj   = new schoolyear();

$activeYear = $yearObj->getActiveYear();
$allClasses = $classObj->fetchAllclasses();
$allOptions = $optionObj->fetchAll();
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
    --gold-light: #fbbf24;
    --success: #10b981;
    --danger: #ef4444;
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

/* ── PAGE LAYOUT ── */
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
.year-badge i { color: var(--gold-light); }

/* ── EXPORT CARD ── */
.export-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    padding: 32px;
    margin-bottom: 24px;
    border: 1px solid var(--border);
    transition: var(--transition);
}
.export-card:hover {
    box-shadow: 0 8px 40px rgba(15,23,42,0.10);
}
.export-card .card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.export-card .card-title i {
    color: var(--accent);
    font-size: 18px;
}

/* ── FILTER TABS ── */
.filter-tabs {
    display: inline-flex;
    background: var(--surface);
    border-radius: var(--radius-sm);
    padding: 4px;
    margin-bottom: 24px;
    gap: 4px;
    border: 1px solid var(--border);
}
.filter-tabs button {
    border: none;
    background: transparent;
    padding: 10px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    color: var(--text-muted);
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}
.filter-tabs button i { font-size: 14px; }
.filter-tabs button:hover {
    color: var(--text);
    background: rgba(37,99,235,0.05);
}
.filter-tabs button.active {
    background: var(--accent-gradient);
    color: #fff;
    box-shadow: 0 4px 16px rgba(37,99,235,0.30);
}
.filter-tabs button.active i { color: #fff; }

/* ── FORM ELEMENTS ── */
.form-group {
    margin-bottom: 16px;
}
.form-group label {
    font-weight: 600;
    font-size: 13px;
    color: var(--text);
    display: block;
    margin-bottom: 6px;
}
.form-group label i { color: var(--accent); margin-right: 6px; }
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 14px;
    color: var(--text);
    background: var(--card);
    transition: var(--transition);
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    cursor: pointer;
}
.form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.form-control:hover {
    border-color: var(--accent-light);
}
.form-control:disabled {
    background: var(--surface);
    cursor: not-allowed;
    opacity: 0.7;
}

/* ── KPI MINI ── */
.kpi-mini {
    background: linear-gradient(135deg, #eff6ff, #f8fafc);
    border-left: 4px solid var(--accent);
    border-radius: var(--radius-sm);
    padding: 16px 20px;
    margin: 16px 0 20px;
    display: none;
    align-items: center;
    gap: 16px;
    border: 1px solid #dbeafe;
    animation: slideDown 0.4s ease;
}
.kpi-mini.visible {
    display: flex;
}
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.kpi-mini .kpi-number {
    font-size: 32px;
    font-weight: 900;
    color: var(--accent);
    line-height: 1;
}
.kpi-mini .kpi-label {
    font-size: 13px;
    color: var(--text-muted);
}
.kpi-mini .kpi-label strong { color: var(--text); }
.kpi-mini .kpi-pages {
    margin-left: auto;
    background: var(--accent);
    color: #fff;
    padding: 4px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

/* ── EXPORT BUTTON ── */
.btn-export {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    background: var(--accent-gradient);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: 0 4px 16px rgba(37,99,235,0.25);
    margin-top: 8px;
}
.btn-export:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(37,99,235,0.35);
}
.btn-export:active:not(:disabled) {
    transform: translateY(0);
}
.btn-export:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}
.btn-export i { font-size: 18px; }

/* ── PROGRESS ── */
.progress-wrap {
    margin-top: 20px;
    padding: 20px;
    background: var(--surface);
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    display: none;
}
.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text);
}
.progress-percent {
    color: var(--accent);
}
.progress-track {
    background: #e2e8f0;
    border-radius: 99px;
    height: 8px;
    overflow: hidden;
    position: relative;
}
.progress-fill {
    height: 100%;
    border-radius: 99px;
    background: var(--accent-gradient);
    transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    width: 0%;
    position: relative;
}
.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shimmer 1.2s infinite;
}
@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* ── LOG BOX ── */
.log-box {
    background: #0f172a;
    color: #34d399;
    border-radius: var(--radius-sm);
    padding: 16px 20px;
    font-family: 'SF Mono', 'Fira Code', 'Consolas', monospace;
    font-size: 12px;
    max-height: 160px;
    overflow-y: auto;
    margin-top: 14px;
    display: none;
    line-height: 1.8;
    border: 1px solid rgba(52,211,153,0.10);
}
.log-box::-webkit-scrollbar {
    width: 4px;
}
.log-box::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
}
.log-box::-webkit-scrollbar-thumb {
    background: rgba(52,211,153,0.30);
    border-radius: 4px;
}
.log-box .log-entry {
    opacity: 0.8;
}
.log-box .log-entry:last-child {
    opacity: 1;
    color: #6ee7b7;
}

/* ── SIDEBAR INFO CARD ── */
.info-card {
    background: var(--primary-gradient);
    border-radius: var(--radius);
    padding: 28px;
    color: #fff;
    box-shadow: var(--shadow-lg);
    margin-bottom: 20px;
    border: 1px solid rgba(255,255,255,0.05);
}
.info-card h6 {
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.info-card h6 i { color: var(--gold-light); }
.info-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 13px;
    line-height: 2.2;
}
.info-card ul li {
    padding-left: 6px;
    opacity: 0.85;
}
.info-card ul li strong { color: #fff; opacity: 1; }
.info-card ul li::before {
    content: '▸ ';
    color: var(--gold-light);
}
.info-card hr {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.10);
    margin: 16px 0;
}
.info-card .info-note {
    font-size: 12px;
    opacity: 0.6;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.info-card .info-note i { font-size: 14px; margin-top: 1px; }

/* ── QUICK LINKS ── */
.quick-links {
    background: var(--card);
    border-radius: var(--radius);
    padding: 24px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-lg);
}
.quick-links h6 {
    font-weight: 700;
    font-size: 13px;
    color: var(--text);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.quick-links h6 i { color: var(--accent); }
.quick-links .btn-quick {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: var(--radius-sm);
    border: 2px solid var(--border);
    background: var(--card);
    color: var(--text);
    font-weight: 600;
    font-size: 13px;
    transition: var(--transition);
    cursor: pointer;
    text-decoration: none;
    width: 100%;
    margin-bottom: 8px;
}
.quick-links .btn-quick:last-child { margin-bottom: 0; }
.quick-links .btn-quick:hover {
    border-color: var(--accent);
    background: #eff6ff;
    transform: translateX(4px);
}
.quick-links .btn-quick i { font-size: 16px; }
.quick-links .btn-quick .icon-primary { color: var(--accent); }
.quick-links .btn-quick .icon-danger { color: var(--danger); }

/* ── RESPONSIVE ── */
@media (max-width: 992px) {
    .page-header { flex-direction: column; align-items: flex-start; padding: 24px; }
    .page-header .year-badge { align-self: flex-start; }
}
@media (max-width: 768px) {
    .export-card { padding: 20px; }
    .filter-tabs { flex-wrap: wrap; width: 100%; }
    .filter-tabs button { flex: 1; justify-content: center; padding: 8px 12px; font-size: 12px; }
    .kpi-mini { flex-wrap: wrap; }
    .kpi-mini .kpi-pages { margin-left: 0; width: 100%; text-align: center; }
    .btn-export { width: 100%; justify-content: center; }
    .page-header-icon { width: 44px; height: 44px; font-size: 20px; }
    .page-header h1 { font-size: 18px; }
}
@media (max-width: 480px) {
    .page-header { padding: 16px; }
    .export-card { padding: 16px; }
    .filter-tabs button { font-size: 11px; padding: 6px 10px; }
    .form-control { padding: 10px 14px; font-size: 13px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid" style="padding:0 24px;">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-file-pdf"></i>
            </div>
            <div>
                <h1>Export Groupé de Bulletins</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Année scolaire <strong><?= htmlspecialchars($activeYear['year'] ?? 'En cours') ?></strong>
                </div>
            </div>
        </div>
        <div class="year-badge">
            <i class="fa fa-check-circle"></i>
            <?= $activeYear ? htmlspecialchars($activeYear['year']) : 'Aucune année active' ?>
        </div>
    </div>

    <div class="row">
        <!-- ═══ COLONNE PRINCIPALE ═══ -->
        <div class="col-md-8">
            <div class="export-card">
                <div class="card-title">
                    <i class="fa fa-sliders-h"></i>
                    Sélectionner le filtre d'export
                </div>

                <!-- Onglets -->
                <div class="filter-tabs">
                    <button class="active" onclick="switchFilter('class',this)">
                        <i class="fa fa-users"></i> Par Classe
                    </button>
                    <button onclick="switchFilter('option',this)">
                        <i class="fa fa-tags"></i> Par Option
                    </button>
                </div>

                <!-- Filtre classe -->
                <div id="filterClass">
                    <div class="form-group">
                        <label><i class="fa fa-graduation-cap"></i> Classe</label>
                        <select id="sel_class" class="form-control" onchange="loadStudentCount('class')">
                            <option value="">— Choisir une classe —</option>
                            <?php foreach ($allClasses as $c): ?>
                                <option value="<?= $c['id'] ?>">
                                    <?= htmlspecialchars($c['class'] . ' — ' . $c['option_nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Filtre option -->
                <div id="filterOption" style="display:none;">
                    <div class="form-group">
                        <label><i class="fa fa-bookmark"></i> Option</label>
                        <select id="sel_option" class="form-control" onchange="loadStudentCount('option')">
                            <option value="">— Choisir une option —</option>
                            <?php foreach ($allOptions as $o): ?>
                                <option value="<?= $o['id'] ?>">
                                    <?= htmlspecialchars($o['options']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Info élèves -->
                <div id="countInfo" class="kpi-mini">
                    <span class="kpi-number" id="countVal">0</span>
                    <span class="kpi-label">
                        <strong id="countLabel">0 élève</strong> trouvé
                    </span>
                    <span class="kpi-pages">
                        <i class="fa fa-file-pdf-o"></i> <span id="countVal2">0</span> page<span id="pagePlural"></span>
                    </span>
                </div>

                <!-- Bouton export -->
                <button id="btnExport" class="btn-export" onclick="startExport()" disabled>
                    <i class="fa fa-file-pdf"></i>
                    Générer le PDF groupé
                </button>

                <!-- Progression -->
                <div class="progress-wrap" id="progressWrap">
                    <div class="progress-header">
                        <span>Génération en cours…</span>
                        <span class="progress-percent" id="progressTxt">0%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" id="progressBar" style="width:0%;"></div>
                    </div>
                    <div class="log-box" id="logBox"></div>
                </div>

            </div>
        </div>

        <!-- ═══ COLONNE DROITE ═══ -->
        <div class="col-md-4">

            <!-- Info card -->
            <div class="info-card">
                <h6 class="text-bold text-uppercase text-warning"><i class="fa fa-lightbulb"></i> Comment ça fonctionne</h6>
                <ul>
                    <li>Choisir une <strong>classe</strong> ou une <strong>option</strong></li>
                    <li>Cliquer sur <strong>Générer le PDF</strong></li>
                    <li>Un PDF avec <strong>1 bulletin par page</strong> est téléchargé</li>
                    <li>Chaque bulletin est <strong>complet</strong> (notes, rangs, mentions)</li>
                    <li>Prêt à imprimer directement</li>
                </ul>
                <hr>
                <div class="info-note">
                    <i class="fa fa-clock-o"></i>
                    <span>La génération peut prendre quelques secondes selon le nombre d'élèves.</span>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<script>
// ════════════════════════════════════════════
// STATE
// ════════════════════════════════════════════
let currentFilter = 'class';
let isExporting = false;
let currentCount = 0;

// ════════════════════════════════════════════
// SWITCH FILTER
// ════════════════════════════════════════════
function switchFilter(type, btn) {
    if (isExporting) return;
    currentFilter = type;
    document.querySelectorAll('.filter-tabs button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('filterClass').style.display  = type === 'class'  ? 'block' : 'none';
    document.getElementById('filterOption').style.display = type === 'option' ? 'block' : 'none';
    
    // Cacher les infos et réinitialiser
    const info = document.getElementById('countInfo');
    info.classList.remove('visible');
    info.style.display = 'none';
    document.getElementById('btnExport').disabled = true;
    currentCount = 0;
    
    // Réinitialiser les valeurs affichées
    document.getElementById('countVal').textContent = '0';
    document.getElementById('countVal2').textContent = '0';
    document.getElementById('countLabel').textContent = '0 élève';
    document.getElementById('pagePlural').textContent = 's';
    
    // Déclencher le chargement si une valeur est déjà sélectionnée dans le nouveau filtre
    const select = type === 'class' 
        ? document.getElementById('sel_class') 
        : document.getElementById('sel_option');
    if (select.value) {
        loadStudentCount(type);
    }
}

// ════════════════════════════════════════════
// LOAD STUDENT COUNT
// ════════════════════════════════════════════
function loadStudentCount(type) {
    const id = type === 'class'
        ? document.getElementById('sel_class').value
        : document.getElementById('sel_option').value;

    const info = document.getElementById('countInfo');
    const btn = document.getElementById('btnExport');

    if (!id) {
        info.classList.remove('visible');
        info.style.display = 'none';
        btn.disabled = true;
        currentCount = 0;
        return;
    }

    // Afficher un état de chargement
    info.style.display = 'flex';
    info.classList.add('visible');
    document.getElementById('countVal').textContent = '…';
    document.getElementById('countLabel').textContent = 'Chargement…';
    btn.disabled = true;

    fetch('bulletins_export_api.php?action=count&type=' + type + '&id=' + id)
        .then(r => {
            if (!r.ok) throw new Error('Erreur réseau');
            return r.json();
        })
        .then(data => {
            const count = parseInt(data.count) || 0;
            currentCount = count;
            
            // Mettre à jour l'affichage
            document.getElementById('countVal').textContent = count;
            document.getElementById('countVal2').textContent = count;
            document.getElementById('countLabel').textContent = count + ' élève' + (count > 1 ? 's' : '');
            document.getElementById('pagePlural').textContent = count > 1 ? 's' : '';
            
            // Afficher ou cacher selon le résultat
            if (count > 0) {
                info.style.display = 'flex';
                info.classList.add('visible');
                btn.disabled = false;
            } else {
                info.style.display = 'flex';
                info.classList.add('visible');
                btn.disabled = true;
                document.getElementById('countLabel').textContent = 'Aucun élève';
            }
        })
        .catch(err => {
            console.error('Erreur:', err);
            info.style.display = 'flex';
            info.classList.add('visible');
            document.getElementById('countVal').textContent = '⚠️';
            document.getElementById('countLabel').textContent = 'Erreur de chargement';
            btn.disabled = true;
        });
}

// ════════════════════════════════════════════
// START EXPORT
// ════════════════════════════════════════════
function startExport() {
    if (isExporting) return;
    
    const id = currentFilter === 'class'
        ? document.getElementById('sel_class').value
        : document.getElementById('sel_option').value;

    if (!id) {
        Swal.fire({
            icon: 'warning',
            title: 'Sélection requise',
            text: 'Veuillez sélectionner une classe ou une option.',
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'OK'
        });
        return;
    }

    if (currentCount === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Aucun élève',
            text: 'Cette classe/option ne contient aucun élève actif.',
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'OK'
        });
        return;
    }

    isExporting = true;
    const btn = document.getElementById('btnExport');
    const wrap = document.getElementById('progressWrap');
    const logBox = document.getElementById('logBox');

    // Afficher la progression
    wrap.style.display = 'block';
    logBox.style.display = 'block';
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Génération en cours…';

    setProgress(0);
    addLog('Démarrage de la génération du PDF groupé...');
    addLog(' ' + currentCount + ' élève' + (currentCount > 1 ? 's' : '') + ' à traiter');

    // Simuler la progression
    let prog = 5;
    const interval = setInterval(() => {
        prog = Math.min(prog + Math.random() * 6, 92);
        setProgress(Math.round(prog));
        if (prog >= 20 && prog < 25) addLog('Récupération des élèves...');
        if (prog >= 40 && prog < 45) addLog('Calcul des bulletins...');
        if (prog >= 65 && prog < 70) addLog('Mise en page PDF...');
        if (prog >= 85 && prog < 90) addLog('Finalisation...');
    }, 350);

    // Lancer le téléchargement
    const url = 'bulletin_pdf_group.php?type=' + currentFilter + '&id=' + id;
    const link = document.createElement('a');
    link.href = url;
    link.target = '_blank';
    document.body.appendChild(link);

    setTimeout(() => {
        link.click();
        document.body.removeChild(link);
        clearInterval(interval);
        setProgress(100);
        addLog('PDF généré avec succès ! (' + currentCount + ' bulletins)');
        
        setTimeout(() => {
            btn.innerHTML = '<i class="fa fa-file-pdf-o"></i> Générer le PDF groupé';
            btn.disabled = false;
            isExporting = false;
            setTimeout(() => {
                wrap.style.display = 'none';
                logBox.style.display = 'none';
                // Réinitialiser la barre
                document.getElementById('progressBar').style.width = '0%';
                document.getElementById('progressTxt').textContent = '0%';
            }, 3000);
        }, 800);
    }, 1800);
}

// ════════════════════════════════════════════
// HELPERS
// ════════════════════════════════════════════
function setProgress(pct) {
    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressTxt').textContent = pct + '%';
}

function addLog(msg) {
    const box = document.getElementById('logBox');
    const line = document.createElement('div');
    line.className = 'log-entry';
    line.textContent = '> ' + msg;
    box.appendChild(line);
    box.scrollTop = box.scrollHeight;
}

// ════════════════════════════════════════════
// INITIALISATION
// ════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    // Cacher l'info au départ
    const info = document.getElementById('countInfo');
    info.style.display = 'none';
    info.classList.remove('visible');
    
    // Vérifier si le select classe a une valeur par défaut
    const classSelect = document.getElementById('sel_class');
    if (classSelect.value) {
        loadStudentCount('class');
    }
});

// ════════════════════════════════════════════
// KEYBOARD SHORTCUT: Entrée pour lancer l'export
// ════════════════════════════════════════════
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !document.getElementById('btnExport').disabled && !isExporting) {
        startExport();
    }
});
</script>

<?php include_once("footer.php"); ?>