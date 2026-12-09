<?php
session_start();
require_once("permission.php");
protectPage(['Admin', 'Prefet', 'DE', 'DD', 'Comptable']);
require_once("session_check.php");
require_once("config.php");

$pdo = new PDO(DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$year = $pdo->query("SELECT id,year FROM year_tb WHERE active=1 LIMIT 1")->fetch();
if (!$year) die("Aucune année scolaire active.");
$year_id = $year['id'];

// ─── RÉSULTATS COMMANDANT ──────────────────────────────────────
$cmdResults = $pdo->prepare("
    SELECT
        ec.id, ec.slogan, ec.photo,
        s.fname, s.lname, s.sname, s.matricule,
        c.class, o.options,
        COUNT(v.id) AS votes
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id = ec.student_id
    LEFT JOIN student_enrollment_tb se ON se.student_id = s.id AND se.status = 'active'
    LEFT JOIN year_tb yx ON yx.id = se.year_id AND yx.active = 1
    LEFT JOIN class_tb c ON c.id = se.class_id
    LEFT JOIN option_tb o ON o.id = c.option_id
    LEFT JOIN election_votes_tb v ON v.candidate_id = ec.id
    WHERE ec.post = 'commandant' AND ec.year_id = ?
    GROUP BY ec.id
    ORDER BY votes DESC, s.lname ASC
");
$cmdResults->execute([$year_id]);
$commandants = $cmdResults->fetchAll();
$totalCmdVotes = array_sum(array_column($commandants, 'votes'));

// ─── RÉSULTATS CHEFS DE CLASSE ─────────────────────────────────
$chefResults = $pdo->prepare("
    SELECT
        ec.id, ec.slogan, ec.photo, ec.class_id,
        s.fname, s.lname, s.sname, s.matricule,
        c.class, o.options,
        COUNT(v.id) AS votes
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id = ec.student_id
    LEFT JOIN class_tb c ON c.id = ec.class_id
    LEFT JOIN option_tb o ON o.id = c.option_id
    LEFT JOIN election_votes_tb v ON v.candidate_id = ec.id
    WHERE ec.post = 'chef_classe' AND ec.year_id = ?
    GROUP BY ec.id
    ORDER BY c.class ASC, o.options ASC, votes DESC
");
$chefResults->execute([$year_id]);
$allChefs = $chefResults->fetchAll();

// Grouper par classe
$chefsByClass = [];
foreach ($allChefs as $c) {
    $key = $c['class_id'];
    if (!isset($chefsByClass[$key])) {
        $chefsByClass[$key] = [
            'label' => $c['class'].' '.($c['options'] ?? ''),
            'candidates' => [],
            'total' => 0,
            'winner' => null,
        ];
    }
    $chefsByClass[$key]['candidates'][] = $c;
    $chefsByClass[$key]['total'] += $c['votes'];
    
    if ($chefsByClass[$key]['winner'] === null || $c['votes'] > $chefsByClass[$key]['winner']['votes']) {
        $chefsByClass[$key]['winner'] = $c;
    }
}

// ─── STATISTIQUES ──────────────────────────────────────────────
$totalVoters = $pdo->prepare("SELECT COUNT(DISTINCT voter_id) AS c FROM election_votes_tb WHERE year_id = ?");
$totalVoters->execute([$year_id]);
$totalVoters = (int)$totalVoters->fetchColumn();

$totalChefVotes = array_sum(array_column($allChefs, 'votes'));

include_once("head.php");
include_once("nav.php");
?>

<style>
/* ============================================================ */
/* PAGE DE RÉSULTATS - STYLE PROFESSIONNEL                      */
/* ============================================================ */

:root {
    --navy: #0f1a3a;
    --gold: #c99a2b;
    --gold-light: #f5e6b8;
    --green: #1a7a5a;
    --red: #b33c3c;
    --surface: #f4f6f9;
    --card: #ffffff;
    --border: #d0d5dd;
    --text: #1a1a2e;
    --muted: #6b7a8f;
    --radius: 8px;
}

* {
    box-sizing: border-box;
}

.results-page {
    background: var(--surface);
    min-height: 100vh;
    padding: 30px 20px 60px;
    font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
}

/* ─── CONTENEUR PRINCIPAL ─── */
.results-container {
    max-width: 1100px;
    margin: 0 auto;
}

/* ─── ENTÊTE OFFICIELLE ─── */
.official-header {
    background: linear-gradient(135deg, var(--navy) 0%, #1a2a5e 100%);
    border-radius: var(--radius);
    padding: 28px 35px 24px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 4px 20px rgba(15, 26, 58, 0.15);
    position: relative;
    overflow: visible;
    isolation: isolate;
}

/* Élément décoratif - NE BLOQUE PAS LES CLIQUES */
.official-header::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.03);
    pointer-events: none;
    z-index: 0;
}

.official-header .left {
    position: relative;
    z-index: 1;
}

.official-header .left h1 {
    font-size: 26px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px;
    letter-spacing: -0.5px;
}

.official-header .left h1 i {
    color: var(--gold);
    margin-right: 10px;
}

.official-header .left .meta {
    font-size: 13px;
    color: rgba(255,255,255,0.7);
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.official-header .left .meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* ─── CONTENEUR DROITE AVEC BADGE ET BOUTON ─── */
.official-header .right {
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
    z-index: 10;
    pointer-events: auto;
}

.official-header .right .badge-official {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    padding: 8px 18px;
    border-radius: 30px;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid rgba(255,255,255,0.08);
    pointer-events: none;
}

.badge-official .dot-live {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #34d399;
    animation: pulse-dot 1.8s infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.8); }
}

/* ─── BOUTON IMPRIMER - 100% CLIQUABLE ─── */
.btn-print-action {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 10px 24px !important;
    background: #c99a2b !important;
    color: #ffffff !important;
    border: 2px solid rgba(255,255,255,0.4) !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 0.5px !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    position: relative !important;
    z-index: 100 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    transition: all 0.25s ease !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
    user-select: none !important;
    -webkit-user-select: none !important;
    -moz-user-select: none !important;
    -ms-user-select: none !important;
}

.btn-print-action:hover {
    background: #d4a832 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(201, 154, 43, 0.5) !important;
}

.btn-print-action:active {
    transform: translateY(0) !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
}

.btn-print-action i {
    font-size: 15px !important;
    pointer-events: none !important;
}

/* ─── STATISTIQUES ─── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 30px;
}

.stat-box {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px 16px;
    text-align: center;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    transition: transform 0.2s;
}

.stat-box:hover {
    transform: translateY(-2px);
}

.stat-box .number {
    font-size: 30px;
    font-weight: 800;
    color: var(--navy);
    line-height: 1.1;
    font-family: 'Georgia', serif;
}

.stat-box .label {
    font-size: 12px;
    color: var(--muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

/* ─── SECTION ─── */
.section {
    margin-bottom: 32px;
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--border);
    margin-bottom: 18px;
}

.section-header .title {
    font-size: 16px;
    font-weight: 700;
    color: var(--navy);
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-header .title i {
    color: var(--gold);
}

.section-header .count {
    font-size: 12px;
    color: var(--muted);
    font-weight: 600;
}

/* ─── TABLEAU ─── */
.table-wrap {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}

.table-pro {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}

.table-pro thead {
    background: var(--navy);
}

.table-pro thead th {
    padding: 11px 16px;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    text-align: left;
}

.table-pro thead th:last-child {
    text-align: center;
}

.table-pro tbody tr {
    border-bottom: 1px solid #f0f2f6;
    transition: background 0.2s;
}

.table-pro tbody tr:hover {
    background: #fafbfd;
}

.table-pro tbody tr:last-child {
    border-bottom: none;
}

.table-pro tbody td {
    padding: 10px 16px;
    vertical-align: middle;
}

/* ─── BADGES DE RANG ─── */
.rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
}

.rank-badge.gold {
    background: linear-gradient(135deg, #f5d97e, #c99a2b);
    color: #fff;
    box-shadow: 0 2px 8px rgba(201, 154, 43, 0.3);
}

.rank-badge.silver {
    background: linear-gradient(135deg, #d5d8e0, #94a3b8);
    color: #fff;
}

.rank-badge.bronze {
    background: linear-gradient(135deg, #e8c8a0, #b8863c);
    color: #fff;
}

.rank-badge.default {
    background: #f0f2f6;
    color: var(--muted);
}

/* ─── BADGE ÉLU ─── */
.elu-badge {
    display: inline-block;
    padding: 2px 14px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.elu-badge.gold {
    background: linear-gradient(135deg, #f5d97e, #c99a2b);
    color: #fff;
}

.elu-badge.green {
    background: linear-gradient(135deg, #6ee7b7, #1a7a5a);
    color: #fff;
}

/* ─── PROGRESSION ─── */
.progress-mini {
    display: inline-block;
    width: 80px;
    height: 5px;
    background: #eef0f4;
    border-radius: 4px;
    overflow: hidden;
    vertical-align: middle;
    margin-left: 6px;
}

.progress-mini .bar {
    height: 100%;
    border-radius: 4px;
    transition: width 1.2s ease;
}

/* ─── GROUPES DE CLASSES ─── */
.class-group {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    margin-bottom: 16px;
}

.class-group .group-head {
    padding: 10px 18px;
    background: #f8f9fc;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 700;
    font-size: 14px;
    color: var(--navy);
}

.class-group .group-head i {
    color: var(--gold);
    margin-right: 8px;
}

.class-group .group-head .sub {
    font-weight: 400;
    color: var(--muted);
    font-size: 12px;
}

.class-group .table-wrap {
    border: none;
    border-radius: 0;
    box-shadow: none;
}

.class-group .table-wrap .table-pro tbody tr:last-child td {
    border-bottom: none;
}

/* ─── SIGNATURE ─── */
.signature-area {
    margin-top: 40px;
    padding: 28px 30px 20px;
    border-top: 2px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 20px;
}

.signature-area .left {
    font-size: 12px;
    color: var(--muted);
}

.signature-area .left strong {
    color: var(--text);
}

.signature-area .right {
    text-align: center;
    min-width: 180px;
}

.signature-area .right .line {
    width: 180px;
    border-top: 1px solid var(--text);
    margin: 28px auto 4px;
}

.signature-area .right .role {
    font-size: 11px;
    color: var(--muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.signature-area .right .name {
    font-weight: 800;
    color: var(--navy);
    font-size: 14px;
    margin-top: 2px;
}

/* ═══════════════════════════════════════════════════ */
/* IMPRESSION PROFESSIONNELLE                         */
/* ═══════════════════════════════════════════════════ */
@media print {
    /* ── Masquer les éléments non imprimables ── */
    .no-print,
    .btn-print-action,
    nav,
    .nav,
    .sidebar,
    .left_layout,
    .header,
    #header,
    .footer,
    #footer,
    footer {
        display: none !important;
    }
    
    /* ── Réinitialiser ── */
    body {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Times New Roman', 'Georgia', serif !important;
        font-size: 11pt !important;
        color: #000 !important;
    }

    .midde_cont, 
    .container-fluid, 
    .results-page {
        background: #fff !important;
        padding: 10px !important;
        margin: 0 !important;
        max-width: 100% !important;
    }

    .results-container {
        max-width: 100% !important;
        padding: 0 !important;
    }

    /* ─── En-tête ─── */
    .official-header {
        background: #0f1a3a !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border-radius: 0 !important;
        padding: 15px 20px !important;
        margin-bottom: 15px !important;
        border-bottom: 3px solid #000 !important;
    }

    .official-header .left h1 {
        font-size: 18pt !important;
        color: #fff !important;
    }

    .official-header .left .meta {
        color: rgba(255,255,255,0.8) !important;
        font-size: 10pt !important;
    }

    .official-header .right .badge-official {
        border: 1px solid rgba(255,255,255,0.2) !important;
    }

    /* ─── Stats ─── */
    .stats-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 8px !important;
        margin-bottom: 15px !important;
    }

    .stat-box {
        border: 1px solid #000 !important;
        border-radius: 0 !important;
        padding: 10px 12px !important;
        background: #f9f9f9 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        box-shadow: none !important;
    }

    .stat-box .number {
        font-size: 18pt !important;
        color: #000 !important;
    }

    .stat-box .label {
        font-size: 8pt !important;
        color: #555 !important;
    }

    /* ─── Sections ─── */
    .section {
        margin-bottom: 16px !important;
        page-break-inside: avoid !important;
    }

    .section-header {
        border-bottom: 2px solid #000 !important;
        margin-bottom: 10px !important;
        padding-bottom: 6px !important;
    }

    .section-header .title {
        font-size: 12pt !important;
        color: #000 !important;
    }

    .section-header .count {
        font-size: 9pt !important;
    }

    /* ─── Tableaux ─── */
    .table-wrap {
        border: 1px solid #000 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    .table-pro {
        font-size: 9pt !important;
        width: 100% !important;
        border-collapse: collapse !important;
    }

    .table-pro thead {
        background: #e8e8e8 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border-bottom: 2px solid #000 !important;
    }

    .table-pro thead th {
        color: #000 !important;
        font-size: 8pt !important;
        padding: 5px 8px !important;
        border-bottom: 1px solid #000 !important;
    }

    .table-pro tbody td {
        padding: 4px 8px !important;
        font-size: 9pt !important;
        border-bottom: 1px solid #ddd !important;
    }

    .table-pro tbody tr:last-child td {
        border-bottom: none !important;
    }

    /* ─── Badges ─── */
    .rank-badge {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        width: 20px;
        height: 20px;
        font-size: 9px;
    }

    .rank-badge.gold {
        background: #c99a2b !important;
        color: #fff !important;
    }

    .rank-badge.silver {
        background: #94a3b8 !important;
        color: #fff !important;
    }

    .rank-badge.bronze {
        background: #b8863c !important;
        color: #fff !important;
    }

    .elu-badge {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        font-size: 8pt !important;
        padding: 1px 8px !important;
    }

    .elu-badge.gold {
        background: #c99a2b !important;
        color: #fff !important;
    }

    .elu-badge.green {
        background: #1a7a5a !important;
        color: #fff !important;
    }

    /* ─── Progression ─── */
    .progress-mini {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        width: 50px !important;
        height: 4px !important;
        border: 1px solid #aaa !important;
        background: #fff !important;
    }

    .progress-mini .bar {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        height: 100% !important;
    }

    /* ─── Class groups ─── */
    .class-group {
        border: 1px solid #000 !important;
        border-radius: 0 !important;
        page-break-inside: avoid !important;
        margin-bottom: 10px !important;
    }

    .class-group .group-head {
        background: #f0f0f0 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border-bottom: 1px solid #000 !important;
        padding: 6px 12px !important;
        font-size: 10pt !important;
    }

    /* ─── Signature ─── */
    .signature-area {
        border-top: 2px solid #000 !important;
        padding: 15px 0 5px !important;
        margin-top: 20px !important;
    }

    .signature-area .left {
        font-size: 9pt !important;
        color: #555 !important;
    }

    .signature-area .right .line {
        border-top: 1px solid #000 !important;
        width: 150px !important;
        margin: 20px auto 4px !important;
    }

    .signature-area .right .role {
        font-size: 8pt !important;
        color: #555 !important;
    }

    .signature-area .right .name {
        font-size: 10pt !important;
        color: #000 !important;
    }

    /* ─── Configuration de la page ─── */
    @page {
        size: A4 portrait;
        margin: 12mm 10mm 10mm 10mm;
    }

    /* ─── Éviter les coupures ─── */
    .table-pro tbody tr,
    .class-group,
    .section {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .page-break {
        page-break-before: always !important;
        break-before: page !important;
    }

    /* ─── Veuves et orphelins ─── */
    p, h1, h2, h3, h4, td, th {
        orphans: 3 !important;
        widows: 3 !important;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }
    .official-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }
    .official-header .right {
        width: 100%;
        justify-content: flex-end;
    }
    .table-pro {
        font-size: 12px;
    }
    .table-pro thead th,
    .table-pro tbody td {
        padding: 8px 10px;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .official-header .right {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .btn-print-action {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="results-page">
    <div class="results-container">

        <!-- ═══════ ENTÊTE OFFICIELLE ═══════ -->
        <div class="official-header">
            <div class="left">
                <h1><i class="fa fa-gavel"></i> Résultats des Élections</h1>
                <div class="meta">
                    <span><i class="fa fa-calendar"></i> Année scolaire <?= htmlspecialchars($year['year']) ?></span>
                    <span><i class="fa fa-clock-o"></i> <?= date('d/m/Y à H:i') ?></span>
                    <span><i class="fa fa-flag"></i> Scrutin <?= $totalVoters > 0 ? 'validé' : 'en attente' ?></span>
                </div>
            </div>
            <div class="right no-print">
                <div class="badge-official">
                    <span class="dot-live"></span>
                    En direct
                </div>
                <button type="button" onclick="imprimerPage()" class="btn-print-action" title="Imprimer les résultats officiels">
                    <i class="fa fa-print"></i> Imprimer
                </button>
            </div>
        </div>

        <!-- ═══════ STATISTIQUES ═══════ -->
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number"><?= $totalVoters ?></div>
                <div class="label">👤 Élèves votants</div>
            </div>
            <div class="stat-box">
                <div class="number"><?= $totalCmdVotes ?></div>
                <div class="label">🗳️ Votes Commandant</div>
            </div>
            <div class="stat-box">
                <div class="number"><?= $totalChefVotes ?></div>
                <div class="label">🗳️ Votes Chefs de Classe</div>
            </div>
            <div class="stat-box">
                <div class="number"><?= count($commandants) + count($allChefs) ?></div>
                <div class="label">👥 Candidats total</div>
            </div>
        </div>

        <!-- ═══════ COMMANDANT ═══════ -->
        <div class="section">
            <div class="section-header">
                <div class="title">
                    <i class="fa fa-trophy"></i> Commandant des Élèves
                </div>
                <div class="count"><?= count($commandants) ?> candidats</div>
            </div>

            <div class="table-wrap">
                <table class="table-pro">
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center;">#</th>
                            <th style="width:40%;">Candidat</th>
                            <th style="width:18%;">Classe</th>
                            <th style="width:12%;text-align:center;">Votes</th>
                            <th style="width:12%;text-align:center;">%</th>
                            <th style="width:15%;text-align:center;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($commandants)): ?>
                            <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--muted);">Aucun candidat enregistré</td></tr>
                        <?php else: ?>
                            <?php foreach ($commandants as $i => $c):
                                $rank = $i + 1;
                                $pct = $totalCmdVotes > 0 ? round(($c['votes'] / $totalCmdVotes) * 100, 1) : 0;
                                $rankClass = $rank === 1 ? 'gold' : ($rank === 2 ? 'silver' : ($rank === 3 ? 'bronze' : 'default'));
                                $isElu = $rank === 1 && $c['votes'] > 0;
                            ?>
                                <tr <?= $isElu ? 'style="background:#faf8f0;"' : '' ?>>
                                    <td style="text-align:center;">
                                        <span class="rank-badge <?= $rankClass ?>"><?= $rank ?></span>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            <img src="<?= !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png' ?>" 
                                                 style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--border);"
                                                 onerror="this.src='images/user/user.png'"
                                                 alt="Photo">
                                            <div>
                                                <div style="font-weight:700;font-size:14px;color:var(--navy);">
                                                    <?= htmlspecialchars(strtoupper($c['lname']).' '.$c['fname'].' '.$c['sname']) ?>
                                                </div>
                                                <div style="font-size:11px;color:var(--muted);">Mat. <?= htmlspecialchars($c['matricule']) ?></div>
                                                <?php if (!empty($c['slogan'])): ?>
                                                    <div style="font-size:11px;color:#888;font-style:italic;">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars(($c['class'] ?? '').' '.($c['options'] ?? '')) ?></td>
                                    <td style="text-align:center;font-weight:700;font-size:16px;color:var(--navy);">
                                        <?= $c['votes'] ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <?= $pct ?>%
                                        <div class="progress-mini">
                                            <div class="bar" style="width:<?= $pct ?>%;background:<?= $rank === 1 ? 'var(--gold)' : 'var(--navy)' ?>;"></div>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <?php if ($isElu): ?>
                                            <span class="elu-badge gold">🏆 ÉLU</span>
                                        <?php else: ?>
                                            <span style="font-size:11px;color:var(--muted);">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══════ CHEFS DE CLASSE ═══════ -->
        <div class="section">
            <div class="section-header">
                <div class="title">
                    <i class="fa fa-users"></i> Chefs de Classe
                </div>
                <div class="count"><?= count($chefsByClass) ?> classes</div>
            </div>

            <?php if (empty($chefsByClass)): ?>
                <div style="text-align:center;padding:40px;color:var(--muted);background:var(--card);border-radius:var(--radius);border:1px solid var(--border);">
                    <i class="fa fa-inbox" style="font-size:30px;display:block;margin-bottom:10px;"></i>
                    Aucun candidat enregistré
                </div>
            <?php else: ?>
                <?php foreach ($chefsByClass as $gClassId => $group): ?>
                    <div class="class-group">
                        <div class="group-head">
                            <span><i class="fa fa-graduation-cap"></i> <?= htmlspecialchars($group['label']) ?></span>
                            <span class="sub"><?= $group['total'] ?> vote<?= $group['total'] != 1 ? 's' : '' ?></span>
                        </div>
                        <div class="table-wrap">
                            <table class="table-pro">
                                <thead>
                                    <tr>
                                        <th style="width:45px;text-align:center;">#</th>
                                        <th style="width:55%;">Candidat</th>
                                        <th style="width:15%;text-align:center;">Votes</th>
                                        <th style="width:15%;text-align:center;">%</th>
                                        <th style="width:15%;text-align:center;">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($group['candidates'] as $i => $c):
                                        $rank = $i + 1;
                                        $pct = $group['total'] > 0 ? round(($c['votes'] / $group['total']) * 100, 1) : 0;
                                        $rankClass = $rank === 1 ? 'gold' : ($rank === 2 ? 'silver' : ($rank === 3 ? 'bronze' : 'default'));
                                        $isElu = $rank === 1 && $c['votes'] > 0;
                                    ?>
                                        <tr <?= $isElu ? 'style="background:#faf8f0;"' : '' ?>>
                                            <td style="text-align:center;">
                                                <span class="rank-badge <?= $rankClass ?>"><?= $rank ?></span>
                                            </td>
                                            <td>
                                                <div style="display:flex;align-items:center;gap:12px;">
                                                    <img src="<?= !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png' ?>" 
                                                         style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid var(--border);"
                                                         onerror="this.src='images/user/user.png'"
                                                         alt="Photo">
                                                    <div>
                                                        <div style="font-weight:700;font-size:13px;color:var(--navy);">
                                                            <?= htmlspecialchars(strtoupper($c['lname']).' '.$c['fname'].' '.$c['sname']) ?>
                                                        </div>
                                                        <div style="font-size:11px;color:var(--muted);">Mat. <?= htmlspecialchars($c['matricule']) ?></div>
                                                        <?php if (!empty($c['slogan'])): ?>
                                                            <div style="font-size:11px;color:#888;font-style:italic;">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="text-align:center;font-weight:700;font-size:16px;color:var(--navy);">
                                                <?= $c['votes'] ?>
                                            </td>
                                            <td style="text-align:center;">
                                                <?= $pct ?>%
                                                <div class="progress-mini">
                                                    <div class="bar" style="width:<?= $pct ?>%;background:<?= $rank === 1 ? 'var(--gold)' : 'var(--navy)' ?>;"></div>
                                                </div>
                                            </td>
                                            <td style="text-align:center;">
                                                <?php if ($isElu): ?>
                                                    <span class="elu-badge green">🌟 ÉLU</span>
                                                <?php else: ?>
                                                    <span style="font-size:11px;color:var(--muted);">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- ═══════ SIGNATURE ═══════ -->
        <div class="signature-area">
            <div class="left">
                <strong>Référence :</strong> ELEC-<?= date('Ymd') ?>-<?= date('Hi') ?><br>
                <span style="font-size:11px;color:var(--muted);">Document officiel — Élections INSTIGO</span>
            </div>
            <div class="right">
                <div class="line"></div>
                <div class="role">Le Directeur des Études</div>
                <div class="name"><?= htmlspecialchars($_SESSION['fname'] ?? '').' '.htmlspecialchars($_SESSION['lname'] ?? '').' '.htmlspecialchars($_SESSION['sname'] ?? '') ?></div>
                <div style="font-size:10px;color:var(--muted);margin-top:2px;">Fait à Goma, le <?= date('d/m/Y') ?></div>
            </div>
        </div>

    </div>
</div>

<script>
/**
 * Fonction d'impression fiable
 * Gère tous les cas de figure (clic, clavier, mobile)
 */
function imprimerPage() {
    // Petit délai pour laisser le DOM se stabiliser
    setTimeout(function() {
        window.print();
    }, 100);
}

// Initialisation quand le DOM est prêt
document.addEventListener('DOMContentLoaded', function() {
    
    // Récupérer le bouton d'impression
    var printBtn = document.querySelector('.btn-print-action');
    
    if (printBtn) {
        // S'assurer que le bouton est cliquable
        printBtn.style.pointerEvents = 'auto';
        printBtn.style.cursor = 'pointer';
        
        // Empêcher la propagation du clic
        printBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            imprimerPage();
        });
        
        // Support tactile
        printBtn.addEventListener('touchend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            imprimerPage();
        });
        
        console.log('✅ Bouton imprimer activé et fonctionnel');
    }
    
    // Empêcher le pseudo-élément ::before de bloquer
    var header = document.querySelector('.official-header');
    if (header) {
        header.style.pointerEvents = 'auto';
    }
    
    // Animation des barres de progression
    setTimeout(function() {
        document.querySelectorAll('.progress-mini .bar').forEach(function(el) {
            el.style.transition = 'width 1.2s ease';
        });
    }, 400);
    
});

// Support du raccourci clavier Ctrl+P
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        // Le navigateur gère nativement l'impression
        console.log('⌨️ Raccourci Ctrl+P détecté');
    }
});
</script>

<?php include_once("footer.php"); ?>