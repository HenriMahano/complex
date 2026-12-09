<?php
session_start();
require_once("permission.php");
protectPage(['Admin', 'Prefet', 'Comptable', 'DD', 'DE', 'Eleve', 'library', 'Cyber_IT','Secretaire']);
require_once('config.php');
require_once("session_check.php");
// ── Instanciation unique
$dash = new DashboardStats();

// ── KPIs simples
$todayPayments = $dash->todayPayments();
$todayExpenses = $dash->todayExpenses();
$balance = $todayPayments - $todayExpenses;
$pendingExp = $dash->pendingExpenses();
$totalUsers = $dash->totalUsers();
$onlineUsers = $dash->onlineUsers();
$totalStudents = $dash->totalStudents();
$activeStudents = $dash->activeStudents();
$totalClasses = $dash->totalClasses();
$totalOptions = $dash->totalOptions();
$activeMale = $dash->activeStudentsMale();
$activeFemale = $dash->activeStudentsFemale();
$_dashAll = $dash->all();
$activeYear = $_dashAll['activeYear'];
$year_id = $_dashAll['year_id'];

// ── Finance mensuelle
$fin = $dash->monthlyFinance();
$finMonths = $fin['months'];
$finPay = $fin['payments'];
$finExp = $fin['expenses'];
$finBal = $fin['balance'];

// ── Finance annuelle
$fyRaw = $dash->yearlyFinance();
$fyYears = [];
$fyPay = [];
$fyExp = [];
$fyBal = [];
foreach ($fyRaw as $r) {
    $fyYears[] = (string) $r['year'];
    $p = (float) $r['payments'];
    $e = (float) $r['expenses'];
    $fyPay[] = $p;
    $fyExp[] = $e;
    $fyBal[] = $p - $e;
}

// ── Paiements par classe
$cpRaw = $dash->paymentByClass();
$cpLabels = array_column($cpRaw, 'class_option');
$cpTotals = array_map('floatval', array_column($cpRaw, 'total'));

// ── Élèves par classe & genre
$cgRaw = $dash->studentsByClassGender();
$cgLabels = [];
$cgBoys = [];
$cgGirls = [];
foreach ($cgRaw as $r) {
    $b = (int) ($r['boys'] ?? 0);
    $g = (int) ($r['girls'] ?? 0);
    if ($b + $g > 0) {
        $cgLabels[] = $r['class_option'];
        $cgBoys[] = $b;
        $cgGirls[] = $g;
    }
}

// ── Évolution élèves par année
$syRaw = $dash->studentsByYear();
$syLabels = array_column($syRaw, 'year');
$syTotals = array_map('intval', array_column($syRaw, 'total'));

// ── Bibliothèque
$libData = $dash->monthlyBorrowedAndLate();
$libMonths = $libData['months'];
$libBorrowed = $libData['borrowed'];
$libLate = $libData['late'];

// ── Élèves par classe (donut)
$scRaw = $dash->studentsByClass();
$scLabels = array_column($scRaw, 'class_option');
$scTotals = array_map('intval', array_column($scRaw, 'total'));
$colors10 = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#7b61ff', '#fd7e14', '#20c997', '#0dcaf0', '#6610f2'];

// ── Résultats académiques (appel unique)
$acad = $dash->academicResults();
$acadLabels = $acad['labels'];
$acadMoy = $acad['moy'];
$acadPasse = $acad['passe'];
$acadRep = $acad['repechage'];
$acadDouble = $acad['double'];
$acadTotalEle = $acad['totaux'];
$top5 = $acad['top5'];

$totalPasse = array_sum($acadPasse);
$totalRep = array_sum($acadRep);
$totalDouble = array_sum($acadDouble);
$totalAvecNotes = array_sum($acadTotalEle);
$moyGlobale = count($acadMoy) > 0 ? round(array_sum($acadMoy) / count($acadMoy), 1) : 0;
$top5Names = array_map(fn($x) => $x['name'] . ' (' . $x['classe'] . ')', $top5);
$top5Pcts = array_column($top5, 'pct');

// Variables alias pour compatibilité avec les graphiques
$gClassLabels = $acadLabels;
$gClassMoy = $acadMoy;
$gDecLabels = $acadLabels;
$gDecPasse = $acadPasse;
$gDecRep = $acadRep;
$gDecDbl = $acadDouble;
$tPasse = $totalPasse;
$tRep = $totalRep;
$tDbl = $totalDouble;
// ── Présence du jour ──
$attendance = new Attendance();
$todayStats = $attendance->getTodayAttendanceStats();
$attendanceEvolution = $attendance->getAttendanceEvolution(7);
$attendanceByClass = $attendance->getTodayAttendanceByClass();

// Extraire les données pour le graphique
$attDates = array_column($attendanceEvolution, 'attendance_date');
$attCounts = array_column($attendanceEvolution, 'present_count');

// Formater les dates pour l'affichage
$attDatesFormatted = array_map(function ($d) {
    $date = new DateTime($d);
    return $date->format('d/m');
}, $attDates);

$totalPresent = $todayStats['present_count'] ?? 0;
$totalAbsent = $todayStats['absent_count'] ?? 0;
$totalStudents = $todayStats['total_students'] ?? 0;
$attendanceRate = $totalStudents > 0 ? round($totalPresent / $totalStudents * 100, 1) : 0;
include_once("head.php");
include_once("nav.php");

?>
<!-- ============================================================ -->
<!-- STYLES DASHBOARD PRO                                         -->
<!-- ============================================================ -->
<style>
    :root {
        --primary: #090788;
        --primary-light: #2d2bcc;
        --green: #00c48c;
        --red: #ff4d67;
        --yellow: #ffb800;
        --blue: #4e73df;
        --cyan: #00c5dc;
        --purple: #7b61ff;
        --dark: #1a1a2e;
        --card-bg: #fff;
        --border: rgba(0, 0, 0, 0.07);
        --shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        --radius: 16px;
    }

    /* ── PAGE ── */
    .dash-wrapper {
        background: #f4f6fb;
        min-height: 100vh;
    }

    /* ── SECTION TITLE ── */
    .dash-section-title {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #aaa;
        margin: 28px 0 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dash-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    /* ── KPI CARDS ── */
    .kpi-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 18px;
        position: relative;
        overflow: hidden;
        transition: transform .25s, box-shadow .25s;
        margin-bottom: 20px;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.13);
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        opacity: .08;
        background: var(--kpi-color, #4e73df);
    }

    .kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
        flex-shrink: 0;
        background: var(--kpi-color, #4e73df);
    }

    .kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1;
        margin-bottom: 4px;
    }

    .kpi-label {
        font-size: 12px;
        color: #888;
        font-weight: 600;
    }

    .kpi-trend {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 20px;
    }

    .kpi-trend.up {
        background: #e6faf4;
        color: var(--green);
    }

    .kpi-trend.down {
        background: #fff0f2;
        color: var(--red);
    }

    .kpi-trend.neu {
        background: #f0f0ff;
        color: var(--blue);
    }

    /* ── STAT BARS (genre) ── */
    .stat-row {
        background: #fff;
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }

    .stat-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 600;
        color: #444;
        margin-bottom: 5px;
    }

    .stat-bar-track {
        height: 8px;
        background: #f0f0f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 14px;
    }

    .stat-bar-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 1.5s cubic-bezier(.25, .8, .25, 1);
    }

    .chart-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: box-shadow .2s;
    }

    .chart-card:hover {
        box-shadow: var(--shadow-lg);
    }

    .chart-card-head {
        padding: 16px 20px 12px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chart-card-head h6 {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: var(--text);
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .chart-card-head .badge-pill {
        background: var(--surface);
        color: var(--muted);
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
    }

    .chart-body {
        padding: 16px 18px 18px;
    }

    .chart-body canvas {
        max-height: 280px;
    }

    /* ── PROGRESS BARS ── */
    .prog-list {
        padding: 0;
    }

    .prog-item {
        margin-bottom: 14px;
    }

    .prog-item:last-child {
        margin-bottom: 0;
    }

    .prog-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .prog-name {
        font-size: 12px;
        font-weight: 600;
        color: var(--text);
    }

    .prog-val {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
    }

    .prog-bar {
        height: 8px;
        background: var(--border);
        border-radius: 99px;
        overflow: hidden;
    }

    .prog-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 1.2s cubic-bezier(.4, 0, .2, 1);
    }

    /* ── TOP 5 TABLE ── */
    .top-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .top-table td {
        padding: 10px 8px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .top-table tr:last-child td {
        border-bottom: none;
    }

    .rank-badge {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        color: #fff;
    }

    .rank-1 {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .rank-2 {
        background: linear-gradient(135deg, #94a3b8, #64748b);
    }

    .rank-3 {
        background: linear-gradient(135deg, #cd7c3c, #92400e);
    }

    .rank-n {
        background: var(--border);
        color: var(--muted);
    }


    /* ── CHART CARDS ── */
    .chart-card {
        background: #fff;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 24px;
        transition: transform .25s;
    }

    .chart-card:hover {
        transform: translateY(-3px);
    }

    .chart-header {
        padding: 18px 22px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chart-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-title .badge-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary);
    }

    .chart-sub {
        font-size: 11px;
        color: #bbb;
        margin-top: 2px;
    }

    .chart-body {
        padding: 12px 16px 18px;
    }

    /* ── MINI DONUT ── */
    .mini-donut-wrap {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .mini-legend {
        font-size: 12px;
    }

    .mini-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .mini-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ── TOP 5 TABLE ── */
    .top-table {
        width: 100%;
        border-collapse: collapse;
    }

    .top-table tr {
        border-bottom: 1px solid #f5f5f5;
    }

    .top-table tr:last-child {
        border-bottom: none;
    }

    .top-table td {
        padding: 8px 6px;
        vertical-align: middle;
    }

    .rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        font-size: 11px;
        font-weight: 800;
    }

    .rank-1 {
        background: linear-gradient(135deg, #ffd700, #ffaa00);
        color: #fff;
    }

    .rank-2 {
        background: linear-gradient(135deg, #c0c0c0, #a0a0a0);
        color: #fff;
    }

    .rank-3 {
        background: linear-gradient(135deg, #cd7f32, #a0522d);
        color: #fff;
    }

    .rank-n {
        background: #f0f0f0;
        color: #888;
    }

    .prog-bar {
        height: 5px;
        background: #f0f0f0;
        border-radius: 4px;
        overflow: hidden;
    }

    .prog-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 1.5s ease;
    }

    /* ── CHART CARD HEAD ── */
    .chart-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px 12px;
    }

    .chart-card-head h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
    }

    .badge-pill {
        background: #f0f0ff;
        color: var(--primary);
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ── ACTIVITY FEED ── */
    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f5f5f5;
        font-size: 13px;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* ── RESPONSIVE ── */
    @media(max-width:768px) {
        .kpi-value {
            font-size: 20px;
        }
    }

    /* ══════════════════════════════════════════════
       TOP STUDENTS CAROUSEL — PRO
    ══════════════════════════════════════════════ */
    .top-students-card {
        overflow: visible;
    }

    .top-carousel-wrap {
        position: relative;
        overflow: hidden;
        min-height: 320px;
        background: linear-gradient(145deg, #f8f9ff 0%, #fff 100%);
        border-radius: 0 0 var(--radius) var(--radius);
    }

    /* ── Slides ── */
    .top-slide {
        display: none;
        animation: slideIn .4s cubic-bezier(.4, 0, .2, 1);
    }

    .top-slide.active {
        display: block;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ── Slide intro ── */
    .top-slide-intro {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 36px 24px 50px;
        text-align: center;
    }

    .top-slide-intro-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffd700, #f59e0b);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #fff;
        box-shadow: 0 8px 24px rgba(245, 158, 11, .35);
        margin-bottom: 16px;
    }

    .top-slide-intro-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .top-slide-intro-sub {
        font-size: 13px;
        color: #999;
        margin-bottom: 16px;
    }

    .top-slide-intro-stats {
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 13px;
        font-weight: 600;
        color: #555;
        background: #f0f0ff;
        border-radius: 20px;
        padding: 6px 16px;
    }

    .top-slide-intro-stats .sep {
        color: #ccc;
    }

    /* ── Slide student ── */
    .top-slide-student {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 28px 24px 50px;
        text-align: center;
    }

    /* Avatar avec anneau de couleur */
    .top-slide-avatar-wrap {
        position: relative;
        margin-bottom: 16px;
    }

    .top-slide-rank-ring {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .rank-ring-0 {
        background: linear-gradient(135deg, #ffd700, #f59e0b);
        box-shadow: 0 6px 20px rgba(245, 158, 11, .4);
    }

    .rank-ring-1 {
        background: linear-gradient(135deg, #c0c0c0, #94a3b8);
        box-shadow: 0 6px 20px rgba(148, 163, 184, .4);
    }

    .rank-ring-2 {
        background: linear-gradient(135deg, #cd7f32, #a0522d);
        box-shadow: 0 6px 20px rgba(160, 82, 45, .35);
    }

    .rank-ring-3,
    .rank-ring-4 {
        background: linear-gradient(135deg, #7b61ff, #4e73df);
        box-shadow: 0 6px 20px rgba(123, 97, 255, .3);
    }

    .top-slide-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        background: #eee;
    }

    .top-slide-medal {
        position: absolute;
        bottom: -4px;
        right: -4px;
        font-size: 22px;
        line-height: 1;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, .2));
    }

    /* Texte */
    .top-slide-name {
        font-size: 18px;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .top-slide-class {
        font-size: 12px;
        color: #999;
        font-weight: 600;
        letter-spacing: .4px;
        margin-bottom: 14px;
    }

    .top-slide-score {
        font-size: 32px;
        font-weight: 900;
        letter-spacing: -1px;
        line-height: 1;
        margin-bottom: 8px;
    }

    .top-slide-bar-wrap {
        width: 80%;
        height: 8px;
        background: #f0f0f0;
        border-radius: 99px;
        overflow: hidden;
        margin: 0 auto 14px;
    }

    .top-slide-bar {
        height: 100%;
        width: var(--bar-w);
        background: var(--bar-color);
        border-radius: 99px;
        transition: width 1s cubic-bezier(.4, 0, .2, 1);
    }

    .top-slide-rank-label {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 14px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .top-slide-rank-label.rank-1 {
        background: linear-gradient(135deg, #ffd700, #f59e0b);
        color: #fff;
    }

    .top-slide-rank-label.rank-2 {
        background: linear-gradient(135deg, #c0c0c0, #94a3b8);
        color: #fff;
    }

    .top-slide-rank-label.rank-3 {
        background: linear-gradient(135deg, #cd7f32, #a0522d);
        color: #fff;
    }

    .top-slide-rank-label.rank-n {
        background: #f0f0ff;
        color: var(--primary);
    }

    /* ── Boutons flèches ── */
    .top-carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #fff;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .12);
        color: var(--primary);
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .2s, box-shadow .2s, transform .2s;
        z-index: 10;
    }

    .top-carousel-btn:hover {
        background: var(--primary);
        color: #fff;
        box-shadow: 0 4px 16px rgba(9, 7, 136, .3);
        transform: translateY(-50%) scale(1.1);
    }

    .top-carousel-prev {
        left: 10px;
    }

    .top-carousel-next {
        right: 10px;
    }

    /* ── Dots ── */
    .top-carousel-dots {
        position: absolute;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 6px;
    }

    .top-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ddd;
        cursor: pointer;
        transition: background .25s, transform .25s;
    }

    .top-dot.active {
        background: var(--primary);
        transform: scale(1.3);
    }
</style>

<div class="midde_cont dash-wrapper">
    <div class="container-fluid" style="padding:20px 24px;">

        <?php include_once('alerts.php'); ?>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 1. HEADER BIENVENUE                                    -->
        <!-- ══════════════════════════════════════════════════════ -->
        <div
            style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <div>
                <div style="font-size:22px;font-weight:800;color:var(--dark);">
                    Bonjour, <?= htmlspecialchars($_SESSION['fonction'] ?? '') ?>
                </div>
                <div style="font-size:13px;color:#aaa;">
                    <?= date('l d F Y') ?> —
                    Année scolaire : <strong><?= htmlspecialchars($activeYear['year']) ?></strong>
                </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <?php if (hasRoleBtn(['Admin', 'Prefet', 'Comptable'])): ?>
                    <div
                        style="background:var(--green);color:#fff;border-radius:12px;padding:10px 18px;font-size:13px;font-weight:700;box-shadow:0 4px 14px rgba(0,196,140,.3);">
                        <i class="fa fa-arrow-up"></i>
                        Aujourd'hui : $<?= number_format($todayPayments, 4) ?>
                    </div>
                    <div
                        style="background:var(--red);color:#fff;border-radius:12px;padding:10px 18px;font-size:13px;font-weight:700;box-shadow:0 4px 14px rgba(255,77,103,.3);">
                        <i class="fa fa-arrow-down"></i>
                        Dépenses : $<?= number_format($todayExpenses, 4) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 2. KPI CARDS                                           -->
        <!-- ══════════════════════════════════════════════════════ -->
        <div class="dash-section-title"><i class="fa fa-tachometer"></i> Indicateurs Clés</div>
        <div class="row">

            <!-- Élèves actifs -->
            <div class="col-md-6 col-lg-3">
                <div class="kpi-card" style="--kpi-color:#4e73df;">
                    <div class="kpi-icon"><i class="fa fa-graduation-cap"></i></div>
                    <div>
                        <div class="kpi-value" data-count="<?= $activeStudents ?>"><?= $activeStudents ?></div>
                        <div class="kpi-label">Élèves cette année</div>
                    </div>
                    <div class="kpi-trend neu"><?= $totalStudents ?> total</div>
                </div>
            </div>

            <!-- Genre -->
            <div class="col-md-6 col-lg-3">
                <div class="kpi-card" style="--kpi-color:#7b61ff;">
                    <div class="kpi-icon"><i class="fa fa-users"></i></div>
                    <div>
                        <div class="kpi-value"><?= $activeMale ?> / <?= $activeFemale ?></div>
                        <div class="kpi-label">Garçons / Filles</div>
                    </div>
                    <div class="kpi-trend neu">
                        <?= $activeStudents > 0 ? round($activeFemale / $activeStudents * 100) : 0 ?>% F
                    </div>
                </div>
            </div>

            <!-- Classes -->
            <div class="col-md-6 col-lg-3">
                <div class="kpi-card" style="--kpi-color:#00c5dc;">
                    <div class="kpi-icon"><i class="fa fa-university"></i></div>
                    <div>
                        <div class="kpi-value"><?= $totalClasses ?></div>
                        <div class="kpi-label">Classes actives</div>
                    </div>
                    <div class="kpi-trend neu"><?= $totalOptions ?> options</div>
                </div>
            </div>
            <?php if (hasRoleBtn(['Admin', 'Prefet'])) { ?>
                <!-- Utilisateurs -->
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#00c48c;">
                        <div class="kpi-icon"><i class="fa fa-user-circle"></i></div>
                        <div>
                            <div class="kpi-value"><?= $onlineUsers ?></div>
                            <div class="kpi-label">Connectés maintenant</div>
                        </div>
                        <div class="kpi-trend up"><?= $totalUsers ?> comptes</div>
                    </div>
                </div>
            <?php } else { ?>
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#00c48c;">
                        <div class="kpi-icon"><i class="fa fa-user-circle"></i></div>
                        <div>
                            <div class="kpi-value">?</div>
                            <div class="kpi-label">Connectés maintenant</div>
                        </div>
                        <div class="kpi-trend up">? comptes</div>
                    </div>
                </div>
            <?php } ?>

            <?php if (hasRoleBtn(['Admin', 'Prefet', 'Comptable'])): ?>
                <!-- Balance aujourd'hui -->
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:<?= $balance >= 0 ? '#00c48c' : '#ff4d67' ?>;">
                        <div class="kpi-icon"><i class="fa fa-balance-scale"></i></div>
                        <div>
                            <div class="kpi-value" style="color:<?= $balance >= 0 ? 'var(--green)' : 'var(--red)' ?>;">
                                $<?= number_format(abs($balance), 3) ?>
                            </div>
                            <div class="kpi-label">Balance du jour</div>
                        </div>
                        <div class="kpi-trend <?= $balance >= 0 ? 'up' : 'down' ?>">
                            <?= $balance >= 0 ? 'Bénéfice' : 'Déficit' ?>
                        </div>
                    </div>
                </div>
                <!-- Paiements mois -->
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#ffb800;">
                        <div class="kpi-icon"><i class="fa fa-dollar"></i></div>
                        <div>
                            <div class="kpi-value">$<?= number_format(array_sum($finPay), 4) ?></div>
                            <div class="kpi-label">Paiements (en cours)</div>
                        </div>
                        <div class="kpi-trend up"></div>
                    </div>
                </div>
                <!-- Dépenses mois -->
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#ff4d67;">
                        <div class="kpi-icon"><i class="fa fa-credit-card"></i></div>
                        <div>
                            <div class="kpi-value">$<?= number_format(array_sum($finExp), 4) ?></div>
                            <div class="kpi-label">Dépenses (en cours)</div>
                        </div>
                        <?php if ($pendingExp > 0): ?>
                            <div class="kpi-trend down"><?= $pendingExp ?> en attente</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (hasRoleBtn(['Admin', 'Prefet', 'library'])): ?>
                <!-- Livres empruntés -->
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#4e73df;">
                        <div class="kpi-icon"><i class="fa fa-book"></i></div>
                        <div>
                            <div class="kpi-value"><?= array_sum($libBorrowed) ?></div>
                            <div class="kpi-label">Livres empruntés</div>
                        </div>
                        <div class="kpi-trend <?= array_sum($libLate) > 0 ? 'down' : 'up' ?>">
                            <?= array_sum($libLate) ?> en retard
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <!-- Présence du jour -->
            <div class="col-md-6 col-lg-3">
                <div class="kpi-card" style="--kpi-color:#36b9cc;">
                    <div class="kpi-icon"><i class="fa fa-check-circle"></i></div>
                    <div>
                        <div class="kpi-value"><?= $attendanceRate ?>%</div>
                        <div class="kpi-label">Présence aujourd'hui</div>
                    </div>
                    <div class="kpi-trend <?= $attendanceRate >= 80 ? 'up' : 'down' ?>">
                        <?= $totalPresent ?> / <?= $totalStudents ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 3. BARRE GENRE + MINI DONUT                           -->
        <!-- ══════════════════════════════════════════════════════ -->
        <?php if (hasRoleBtn(['Admin', 'Prefet', 'DE', 'DD', 'Comptable'])): ?>
            <div class="dash-section-title"><i class="fa fa-bar-chart"></i> Répartition des élèves</div>
            <div class="row">
                <!-- Barres progression genre -->
                <div class="col-md-6">
                    <div class="stat-row">
                        <div style="font-size:14px;font-weight:700;color:var(--dark);margin-bottom:18px;">
                            <i class="fa fa-users" style="color:var(--primary);"></i>
                            Genre — Année <?= htmlspecialchars($activeYear['year']) ?>
                        </div>
                        <?php
                        $pctM = $activeStudents > 0 ? round($activeMale / $activeStudents * 100, 1) : 0;
                        $pctF = $activeStudents > 0 ? round($activeFemale / $activeStudents * 100, 1) : 0;
                        ?>
                        <div class="stat-bar-label">
                            <span><i class="fa fa-male" style="color:#4e73df;"></i> Garçons</span>
                            <span style="color:#4e73df;font-weight:800;"><?= $activeMale ?> (<?= $pctM ?>%)</span>
                        </div>
                        <div class="stat-bar-track">
                            <div class="stat-bar-fill"
                                style="width:<?= $pctM ?>%;background:linear-gradient(90deg,#4e73df,#7b9ef5);"></div>
                        </div>
                        <div class="stat-bar-label">
                            <span><i class="fa fa-female" style="color:#e91e8c;"></i> Filles</span>
                            <span style="color:#e91e8c;font-weight:800;"><?= $activeFemale ?> (<?= $pctF ?>%)</span>
                        </div>
                        <div class="stat-bar-track">
                            <div class="stat-bar-fill"
                                style="width:<?= $pctF ?>%;background:linear-gradient(90deg,#e91e8c,#f96bba);"></div>
                        </div>
                        <div style="margin-top:10px;padding:12px;background:#f8f9ff;border-radius:10px;text-align:center;">
                            <strong style="font-size:18px;color:var(--primary);"><?= $activeStudents ?></strong>
                            <span style="font-size:12px;color:#aaa;margin-left:4px;">élèves inscrits cette année</span>
                        </div>
                    </div>
                </div>

                <!-- Donut doughnut -->
                <div class="col-md-6">
                    <div class="stat-row" style="display:flex;flex-direction:column;height:100%;justify-content:center;">
                        <div style="font-size:14px;font-weight:700;color:var(--dark);margin-bottom:18px;">
                            <i class="fa fa-pie-chart" style="color:var(--primary);"></i>
                            Répartition par classe (Top)
                        </div>
                        <div class="mini-donut-wrap">
                            <div style="position:relative;width:150px;flex-shrink:0;">
                                <canvas id="miniDonutChart" width="150" height="150"></canvas>
                                <div
                                    style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                                    <div style="font-size:20px;font-weight:800;color:var(--dark);"><?= $activeStudents ?>
                                    </div>
                                    <div style="font-size:9px;color:#aaa;">Total</div>
                                </div>
                            </div>
                            <div class="mini-legend">
                                <?php
                                $colors10 = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#7b61ff', '#fd7e14', '#20c997', '#0dcaf0', '#6610f2'];
                                $topClasses = array_slice($scLabels, 0, 5, true);
                                foreach ($topClasses as $i => $lbl):
                                    ?>
                                    <div class="mini-legend-item">
                                        <div class="mini-legend-dot" style="background:<?= $colors10[$i % 10] ?>;"></div>
                                        <span><?= htmlspecialchars($lbl) ?></span>
                                        <strong style="margin-left:auto;padding-left:8px;"><?= $scTotals[$i] ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif; // fin répartition ?>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 4. GRAPHIQUES FINANCE                                  -->
        <!-- ══════════════════════════════════════════════════════ -->
        <?php if (hasRoleBtn(['Admin', 'Prefet', 'Comptable'])): ?>
            <div class="dash-section-title"><i class="fa fa-line-chart"></i> Analyse Financière</div>
            <div class="row">

                <!-- Finance mensuelle -->
                <div class="col-md-8">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title">
                                    <span class="badge-dot"></span>
                                    Paiements & Dépenses Mensuels
                                </div>
                                <div class="chart-sub">Évolution sur l'année en cours</div>
                            </div>
                            <div style="display:flex;gap:14px;font-size:12px;font-weight:600;">
                                <span style="color:var(--green);"><i class="fa fa-circle"></i> Paiements</span>
                                <span style="color:var(--red);"><i class="fa fa-circle"></i> Dépenses</span>
                                <span style="color:var(--blue);"><i class="fa fa-circle"></i> Balance</span>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="finMonthChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>

                <!-- Doughnut balance -->
                <div class="col-md-4">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot" style="background:var(--yellow);"></span>
                                    Balance Totale</div>
                                <div class="chart-sub">Paiements vs Dépenses</div>
                            </div>
                        </div>
                        <div class="chart-body" style="display:flex;flex-direction:column;align-items:center;">
                            <canvas id="balanceDonut" style="max-height:200px;max-width:200px;"></canvas>
                            <div style="margin-top:16px;text-align:center;">
                                <div
                                    style="font-size:24px;font-weight:800;color:<?= array_sum($finBal) >= 0 ? 'var(--green)' : 'var(--red)' ?>;">
                                    $<?= number_format(abs(array_sum($finBal)), 2) ?>
                                </div>
                                <div style="font-size:12px;color:#aaa;">
                                    <?= array_sum($finBal) >= 0 ? 'Bénéfice net' : 'Déficit net' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paiements par classe -->
                <div class="col-md-6">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot" style="background:var(--cyan);"></span>
                                    Paiements par Classe</div>
                                <div class="chart-sub">Année en cours</div>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="classPayChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>

                <!-- Finance annuelle -->
                <div class="col-md-6">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot" style="background:var(--purple);"></span>
                                    Analyse Financière Annuelle</div>
                                <div class="chart-sub">Historique toutes années</div>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="finYearChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>

            </div>
        <?php endif; // fin finance ?>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 5. GRAPHIQUES SCOLAIRES                               -->
        <!-- ══════════════════════════════════════════════════════ -->
        <?php if (hasRoleBtn(['Admin', 'Prefet', 'DE', 'DD'])): ?>
            <div class="dash-section-title"><i class="fa fa-graduation-cap"></i> Statistiques Scolaires</div>
            <div class="row">

                <!-- Élèves par classe & genre -->
                <div class="col-md-8">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot" style="background:var(--blue);"></span>
                                    Élèves par Classe & Genre</div>
                                <div class="chart-sub">Année <?= htmlspecialchars($activeYear['year']) ?></div>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="classGenderChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>

                <!-- Évolution par année (sparkline style) -->
                <div class="col-md-4">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot"></span> Évolution des Effectifs</div>
                                <div class="chart-sub">Par année scolaire</div>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="yearEvolutionChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>

            </div>

        <?php endif; // fin scolaire ?>

        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 6. BIBLIOTHÈQUE                                        -->
        <!-- ══════════════════════════════════════════════════════ -->
        <?php if (hasRoleBtn(['Admin', 'Prefet', 'Comptable', 'library'])): ?>
            <div class="dash-section-title"><i class="fa fa-book"></i> Bibliothèque</div>
            <div class="row">
                <div class="col-md-12">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title"><span class="badge-dot" style="background:#1f78b4;"></span>
                                    Emprunts & Retards Mensuels</div>
                                <div class="chart-sub">Analyse de l'activité de la bibliothèque cette année</div>
                            </div>
                            <div style="display:flex;gap:14px;font-size:12px;font-weight:600;">
                                <span style="color:#1f78b4;"><i class="fa fa-circle"></i> Empruntés</span>
                                <span style="color:#e08a00;"><i class="fa fa-circle"></i> En retard</span>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="libChart" style="max-height:220px;"></canvas></div>
                    </div>
                </div>
            </div>

        <?php endif; // fin bibliothèque ?>
        <!-- Graphique Présence -->
        <?php if (hasRoleBtn(['DD'])): ?>
            <div class="dash-section-title"><i class="fa fa-calendar-check"></i> Suivi des Présences</div>
            <div class="row">
                <!-- Évolution des présences -->
                <div class="col-md-8">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title">
                                    <span class="badge-dot" style="background:#36b9cc;"></span>
                                    Évolution des Présences (7 derniers jours)
                                </div>
                                <div class="chart-sub">Nombre d'élèves présents par jour</div>
                            </div>
                        </div>
                        <div class="chart-body">
                            <canvas id="attendanceEvolutionChart" style="max-height:250px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Présence par classe -->
                <div class="col-md-4">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title">
                                    <span class="badge-dot" style="background:#4e73df;"></span>
                                    Présence par Classe
                                </div>
                                <div class="chart-sub">Taux de présence aujourd'hui</div>
                            </div>
                        </div>
                        <div class="chart-body">
                            <?php if (!empty($attendanceByClass)): ?>
                                <?php foreach (array_slice($attendanceByClass, 0, 5) as $class):
                                    $rate = $class['attendance_rate'] ?? 0;
                                    $barColor = $rate >= 80 ? '#1cc88a' : ($rate >= 60 ? '#f6c23e' : '#e74a3b');
                                    ?>
                                    <div class="prog-item">
                                        <div class="prog-meta">
                                            <span
                                                class="prog-name"><?= htmlspecialchars($class['class'] . ' ' . ($class['option_name'] ?? '')) ?></span>
                                            <span class="prog-val" style="color:<?= $barColor ?>;"><?= $rate ?>%</span>
                                        </div>
                                        <div class="prog-bar">
                                            <div class="prog-fill" style="width:<?= $rate ?>%;background:<?= $barColor ?>;"></div>
                                        </div>
                                        <div style="font-size:10px;color:#aaa;margin-top:2px;">
                                            <?= $class['present'] ?> / <?= $class['total'] ?> présents
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="text-align:center;color:#aaa;padding:20px;">
                                    <i class="fa fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                                    Aucune donnée de présence
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- ══════════════════════════════════════════════════════ -->
        <!-- 7. RÉSULTATS ACADÉMIQUES                               -->
        <!-- ══════════════════════════════════════════════════════ -->
        <?php if (hasRoleBtn(['Admin', 'Prefet', 'DE', 'Cyber_IT']) && !empty($acadLabels)): ?>

            <div class="dash-section-title"><i class="fa fa-trophy"></i> Résultats Académiques —
                <?= htmlspecialchars($activeYear['year']) ?>
            </div>

            <!-- KPI académiques -->
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#1cc88a;">
                        <div class="kpi-icon"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <div class="kpi-value" style="color:#1cc88a;"><?= $totalPasse ?></div>
                            <div class="kpi-label">Élèves qui passent</div>
                        </div>
                        <?php if ($totalAvecNotes > 0): ?>
                            <div class="kpi-trend up"><?= round($totalPasse / $totalAvecNotes * 100) ?>%</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#f6c23e;">
                        <div class="kpi-icon"><i class="fa fa-refresh"></i></div>
                        <div>
                            <div class="kpi-value" style="color:#f6c23e;"><?= $totalRep ?></div>
                            <div class="kpi-label">Repêchage</div>
                        </div>
                        <?php if ($totalAvecNotes > 0): ?>
                            <div class="kpi-trend neu"><?= round($totalRep / $totalAvecNotes * 100) ?>%</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#e74a3b;">
                        <div class="kpi-icon"><i class="fa fa-times-circle"></i></div>
                        <div>
                            <div class="kpi-value" style="color:#e74a3b;"><?= $totalDouble ?></div>
                            <div class="kpi-label">Doublent</div>
                        </div>
                        <?php if ($totalAvecNotes > 0): ?>
                            <div class="kpi-trend down"><?= round($totalDouble / $totalAvecNotes * 100) ?>%</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card" style="--kpi-color:#7b61ff;">
                        <div class="kpi-icon"><i class="fa fa-line-chart"></i></div>
                        <div>
                            <div class="kpi-value" style="color:#7b61ff;"><?= $moyGlobale ?>%</div>
                            <div class="kpi-label">Moyenne générale</div>
                        </div>
                        <div class="kpi-trend <?= $moyGlobale >= 50 ? 'up' : 'down' ?>">
                            <?= $moyGlobale >= 50 ? 'Réussite' : 'Insuffisant' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Graphique : Donut résultats globaux -->
                <div class="col-md-5">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title">
                                    <span class="badge-dot" style="background:#1cc88a;"></span>
                                    Taux de Réussite Global
                                </div>
                                <div class="chart-sub"><?= $totalAvecNotes ?> élèves évalués cette année</div>
                            </div>
                        </div>
                        <div class="chart-body" style="display:flex;flex-direction:column;align-items:center;">
                            <canvas id="acadDonut" style="max-height:220px;max-width:220px;"></canvas>
                            <div style="display:flex;gap:16px;margin-top:14px;font-size:12px;font-weight:700;">
                                <span style="color:#1cc88a;"><i class="fa fa-circle"></i> Passe <?= $totalPasse ?></span>
                                <span style="color:#f6c23e;"><i class="fa fa-circle"></i> Rép. <?= $totalRep ?></span>
                                <span style="color:#e74a3b;"><i class="fa fa-circle"></i> Dbl <?= $totalDouble ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphique : Résultats empilés par classe -->
                <div class="col-md-7">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div>
                                <div class="chart-title">
                                    <span class="badge-dot" style="background:#36b9cc;"></span>
                                    Résultats par Classe (Passe / Repêchage / Double)
                                </div>
                                <div class="chart-sub">Comparatif entre classes —
                                    <?= htmlspecialchars($activeYear['year']) ?>
                                </div>
                            </div>
                            <div style="display:flex;gap:14px;font-size:12px;font-weight:600;">
                                <span style="color:#1cc88a;"><i class="fa fa-circle"></i> Passe</span>
                                <span style="color:#f6c23e;"><i class="fa fa-circle"></i> Repêchage</span>
                                <span style="color:#e74a3b;"><i class="fa fa-circle"></i> Double</span>
                            </div>
                        </div>
                        <div class="chart-body"><canvas id="acadStackChart" style="max-height:280px;"></canvas></div>
                    </div>
                </div>
                <!-- Top 5 tableau élégant -->
                <div class="col-md-6">
                    <div class="chart-card">
                        <div class="chart-card-head">
                            <h6>Top 5 Meilleurs Élèves</h6>
                            <span class="badge-pill">Classement année en cours</span>
                        </div>
                        <div class="chart-body">
                            <table class="top-table">
                                <?php foreach ($top5 as $i => $s):
                                    $rankClass = $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-n'));
                                    $pct = $s['pct'];
                                    $barColor = $pct >= 80 ? '#10b981' : ($pct >= 65 ? '#3b82f6' : ($pct >= 50 ? '#f59e0b' : '#ef4444'));
                                    ?>
                                    <tr>
                                        <td style="width:32px;"><span class="rank-badge <?= $rankClass ?>"><?= $i + 1 ?></span>
                                        </td>
                                        <td>
                                            <div style="font-size:13px;font-weight:700;color:var(--text);">
                                                <?= htmlspecialchars($s['name']) ?>
                                            </div>
                                            <div style="font-size:11px;color:var(--muted);">
                                                <?= htmlspecialchars($s['classe']) ?>
                                            </div>
                                        </td>
                                        <td style="width:100px;">
                                            <div
                                                style="font-size:13px;font-weight:800;color:<?= $barColor ?>;text-align:right;">
                                                <?= $pct ?>%
                                            </div>
                                            <div class="prog-bar" style="margin-top:4px;">
                                                <div class="prog-fill" style="width:<?= $pct ?>%;background:<?= $barColor ?>;">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($top5)): ?>
                                    <tr>
                                        <td colspan="3" style="text-align:center;color:var(--muted);padding:30px;">Aucune note
                                            saisie</td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card top-students-card">
                        <div class="chart-card-head">
                            <h6><i class="fa fa-star" style="color:#f59e0b;margin-right:6px;"></i> Meilleurs Élèves</h6>
                            <span class="badge-pill">Classement année en cours</span>
                        </div>

                        <!-- ── CAROUSEL PRO ── -->
                        <div class="top-carousel-wrap">
                            <!-- Slide intro -->
                            <div class="top-slide active" id="slide-0">
                                <div class="top-slide-intro">
                                    <div class="top-slide-intro-icon">
                                        <i class="fa fa-trophy"></i>
                                    </div>
                                    <div class="top-slide-intro-title">Palmarès <?= htmlspecialchars($activeYear['year']) ?>
                                    </div>
                                    <div class="top-slide-intro-sub">Les élèves les plus performants de l'INSTIGO</div>
                                    <div class="top-slide-intro-stats">
                                        <span><strong><?= count($top5) ?></strong> lauréats</span>
                                        <span class="sep">·</span>
                                        <span>Moyenne max :
                                            <strong><?= !empty($top5) ? $top5[0]['pct'] : 0 ?>%</strong></span>
                                    </div>
                                </div>
                            </div>

                            <?php foreach ($top5 as $i => $s):
                                $rankClass = $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-n'));
                                $pct = $s['pct'];
                                $barColor = $pct >= 80 ? '#10b981' : ($pct >= 65 ? '#3b82f6' : ($pct >= 50 ? '#f59e0b' : '#ef4444'));
                                $medalIcon = $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : '#' . ($i + 1)));
                                $rankLabel = $i === 0 ? 'Or' : ($i === 1 ? 'Argent' : ($i === 2 ? 'Bronze' : 'Top ' . ($i + 1)));
                                ?>
                                <div class="top-slide" id="slide-<?= $i + 1 ?>">
                                    <div class="top-slide-student">
                                        <!-- Avatar -->
                                        <div class="top-slide-avatar-wrap">
                                            <div class="top-slide-rank-ring rank-ring-<?= $i ?>">
                                                <img class="top-slide-avatar"
                                                    src="images/student/<?= htmlspecialchars($s['image']) ?>"
                                                    alt="<?= htmlspecialchars($s['name']) ?>"
                                                    onerror="this.src='images/logo/logo_icon.png'">
                                            </div>
                                            <div class="top-slide-medal"><?= $medalIcon ?></div>
                                        </div>

                                        <!-- Infos -->
                                        <div class="top-slide-name"><?= htmlspecialchars($s['name']) ?></div>
                                        <div class="top-slide-class"><?= htmlspecialchars($s['classe']) ?></div>

                                        <!-- Score -->
                                        <div class="top-slide-score" style="color:<?= $barColor ?>;"><?= $pct ?>%</div>
                                        <div class="top-slide-bar-wrap">
                                            <div class="top-slide-bar"
                                                style="--bar-w:<?= $pct ?>%;--bar-color:<?= $barColor ?>;"></div>
                                        </div>

                                        <!-- Médaille label -->
                                        <div class="top-slide-rank-label <?= $rankClass ?>"><?= $rankLabel ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if (empty($top5)): ?>
                                <div class="top-slide active" id="slide-empty">
                                    <div style="padding:40px;text-align:center;color:#aaa;">
                                        <i class="fa fa-inbox" style="font-size:36px;margin-bottom:12px;display:block;"></i>
                                        Aucune note saisie
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Contrôles -->
                            <button class="top-carousel-btn top-carousel-prev" onclick="topCarouselMove(-1)"
                                aria-label="Précédent">
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            <button class="top-carousel-btn top-carousel-next" onclick="topCarouselMove(1)"
                                aria-label="Suivant">
                                <i class="fa fa-chevron-right"></i>
                            </button>

                            <!-- Dots -->
                            <div class="top-carousel-dots">
                                <?php for ($d = 0; $d <= count($top5); $d++): ?>
                                    <span class="top-dot <?= $d === 0 ? 'active' : '' ?>"
                                        onclick="topCarouselGo(<?= $d ?>)"></span>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <!-- ── FIN CAROUSEL ── -->

                    </div>
                </div>

            </div>
        <?php endif; ?>

    </div><!-- /container-fluid -->
</div><!-- /dash-wrapper -->

<!-- ============================================================ -->
<!-- SCRIPTS CHART.JS                                             -->
<!-- ============================================================ -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ── Defaults globaux
        Chart.defaults.font.family = "'Segoe UI', Arial, sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.plugins.legend.labels.usePointStyle = true;
        Chart.defaults.animation.duration = 1800;
        Chart.defaults.animation.easing = 'easeInOutCubic';

        const PALETTE = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#7b61ff', '#fd7e14', '#20c997', '#0dcaf0', '#6610f2'];

        function mkGrad(ctx, c1, c2) {
            const g = ctx.createLinearGradient(0, 0, 0, 280);
            g.addColorStop(0, c1); g.addColorStop(1, c2); return g;
        }

        // ─────────────────────────────────────────────
        // 1. FINANCE MENSUELLE — ligne avec gradients
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('finMonthChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($finMonths) ?>,
                    datasets: [
                        {
                            label: 'Paiements',
                            data: <?= json_encode($finPay) ?>,
                            borderColor: '#00c48c',
                            backgroundColor: mkGrad(ctx, 'rgba(0,196,140,.35)', 'rgba(0,196,140,0)'),
                            fill: true, tension: .45,
                            pointRadius: 4, pointHoverRadius: 8,
                            pointBackgroundColor: '#00c48c',
                            pointBorderColor: '#fff', pointBorderWidth: 2
                        },
                        {
                            label: 'Dépenses',
                            data: <?= json_encode($finExp) ?>,
                            borderColor: '#ff4d67',
                            backgroundColor: mkGrad(ctx, 'rgba(255,77,103,.25)', 'rgba(255,77,103,0)'),
                            fill: true, tension: .45,
                            pointRadius: 4, pointHoverRadius: 8,
                            pointBackgroundColor: '#ff4d67',
                            pointBorderColor: '#fff', pointBorderWidth: 2
                        },
                        {
                            label: 'Balance',
                            data: <?= json_encode($finBal) ?>,
                            borderColor: '#4e73df',
                            backgroundColor: 'transparent',
                            borderDash: [6, 4], tension: .45,
                            pointRadius: 3, pointHoverRadius: 7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            padding: 12, cornerRadius: 10,
                            callbacks: { label: c => ' ' + c.dataset.label + ' : $' + c.parsed.y.toLocaleString() }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { callback: v => '$' + v.toLocaleString() }
                        }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 2. BALANCE DONUT
        // ─────────────────────────────────────────────
        (function () {
            const totPay = <?= array_sum($finPay) ?>;
            const totExp = <?= array_sum($finExp) ?>;
            const el_bd = document.getElementById('balanceDonut');
            if (!el_bd) return;
            new Chart(el_bd, {
                type: 'doughnut',
                data: {
                    labels: ['Paiements', 'Dépenses'],
                    datasets: [{
                        data: [totPay, totExp],
                        backgroundColor: ['rgba(0,196,140,.85)', 'rgba(255,77,103,.85)'],
                        borderWidth: 3, borderColor: '#fff',
                        hoverOffset: 10
                    }]
                },
                options: {
                    cutout: '72%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 12 } },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: { label: c => ' $' + c.parsed.toLocaleString() }
                        }
                    },
                    animation: { animateRotate: true }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 3. PAIEMENTS PAR CLASSE — barres horizontales
        // ─────────────────────────────────────────────
        (function () {
            const labels = <?= json_encode($cpLabels) ?>;
            const totals = <?= json_encode($cpTotals) ?>;
            const el = document.getElementById('classPayChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Montant ($)',
                        data: totals,
                        backgroundColor: labels.map((_, i) => PALETTE[i % PALETTE.length] + 'CC'),
                        borderRadius: 8, borderSkipped: false
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: { label: c => ' $' + c.parsed.x.toLocaleString() }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { callback: v => '$' + v.toLocaleString() }
                        },
                        y: { grid: { display: false } }
                    },
                    animations: { x: { from: 0 }, y: { delay: ctx => ctx.dataIndex * 60 } }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 4. FINANCE ANNUELLE
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('finYearChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($fyYears) ?>,
                    datasets: [
                        {
                            label: 'Paiements', data: <?= json_encode($fyPay) ?>,
                            backgroundColor: 'rgba(0,196,140,.8)', borderRadius: 6
                        },
                        {
                            label: 'Dépenses', data: <?= json_encode($fyExp) ?>,
                            backgroundColor: 'rgba(255,77,103,.8)', borderRadius: 6
                        },
                        {
                            label: 'Balance', data: <?= json_encode($fyBal) ?>,
                            type: 'line', borderColor: '#4e73df', backgroundColor: 'transparent',
                            tension: .4, pointRadius: 5, pointHoverRadius: 8,
                            pointBackgroundColor: '#4e73df', pointBorderColor: '#fff', pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)', padding: 12,
                            callbacks: { label: c => ' ' + c.dataset.label + ' : $' + c.parsed.y.toLocaleString() }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { callback: v => '$' + v.toLocaleString() }
                        }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 5. ÉLÈVES PAR CLASSE & GENRE — barres empilées
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('classGenderChart');
            if (!el) return;
            new Chart(el, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($cgLabels) ?>,
                    datasets: [
                        {
                            label: 'Garçons',
                            data: <?= json_encode($cgBoys) ?>,
                            backgroundColor: 'rgba(78,115,223,.85)',
                            borderRadius: 4
                        },
                        {
                            label: 'Filles',
                            data: <?= json_encode($cgGirls) ?>,
                            backgroundColor: 'rgba(233,30,140,.75)',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)', padding: 10,
                            callbacks: { label: c => ' ' + c.dataset.label + ' : ' + c.parsed.y + ' élèves' }
                        }
                    },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' } }
                    },
                    animations: { y: { from: 0 }, x: { delay: ctx => ctx.dataIndex * 60 } }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 6. ÉVOLUTION PAR ANNÉE — sparkline area
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('yearEvolutionChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            const grad = mkGrad(ctx, 'rgba(78,115,223,.45)', 'rgba(78,115,223,0)');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($syLabels) ?>,
                    datasets: [{
                        label: "Élèves",
                        data: <?= json_encode($syTotals) ?>,
                        borderColor: '#4e73df',
                        backgroundColor: grad,
                        fill: true, tension: .5,
                        pointRadius: 5, pointHoverRadius: 9,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4e73df', pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: { label: c => ' ' + c.parsed.y + ' élèves' }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' } }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 7. BIBLIOTHÈQUE — aire
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('libChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= json_encode($libMonths) ?>,
                    datasets: [
                        {
                            label: 'Empruntés',
                            data: <?= json_encode($libBorrowed) ?>,
                            borderColor: '#1f78b4',
                            backgroundColor: mkGrad(ctx, 'rgba(31,120,180,.35)', 'rgba(31,120,180,0)'),
                            fill: true, tension: .5,
                            pointRadius: 4, pointHoverRadius: 8,
                            pointBackgroundColor: '#1f78b4', pointBorderColor: '#fff', pointBorderWidth: 2
                        },
                        {
                            label: 'En retard',
                            data: <?= json_encode($libLate) ?>,
                            borderColor: '#e08a00',
                            backgroundColor: mkGrad(ctx, 'rgba(224,138,0,.25)', 'rgba(224,138,0,0)'),
                            fill: true, tension: .5,
                            pointRadius: 4, pointHoverRadius: 8,
                            pointBackgroundColor: '#e08a00', pointBorderColor: '#fff', pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: { backgroundColor: 'rgba(20,20,40,.92)', padding: 10 }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' } }
                    }
                }
            });
        })();
        // ─────────────────────────────────────────────
        // ÉVOLUTION DES PRÉSENCES
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('attendanceEvolutionChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            const labels = <?= json_encode($attDatesFormatted) ?>;
            const data = <?= json_encode($attCounts) ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Présents',
                        data: data,
                        backgroundColor: 'rgba(54,185,204,0.75)',
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: {
                                label: c => ' ' + c.parsed.y + ' élèves présents'
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { precision: 0 }
                        }
                    },
                    animation: { duration: 1500, easing: 'easeInOutCubic' }
                }
            });
        })();
        // ─────────────────────────────────────────────
        // 8. MINI DONUT — Top classes
        // ─────────────────────────────────────────────
        (function () {
            const labels = <?= json_encode(array_slice($scLabels, 0, 6)) ?>;
            const data = <?= json_encode(array_slice($scTotals, 0, 6)) ?>;
            const colors = <?= json_encode(array_slice($colors10, 0, 6)) ?>;
            new Chart(document.getElementById('miniDonutChart'), {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{ data: data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff', hoverOffset: 6 }]
                },
                options: {
                    cutout: '68%',
                    plugins: {
                        legend: { display: false }, tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: { label: c => ' ' + c.label + ' : ' + c.parsed + ' élèves' }
                        }
                    },
                    animation: { animateRotate: true, duration: 1600 }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 9. ACADÉMIQUE — Moyenne par classe
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('acadMoyChart');
            if (!el) return;
            const ctx = el.getContext('2d');
            const moys = <?= json_encode($acadMoy) ?>;
            const labels = <?= json_encode($acadLabels) ?>;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Moyenne (%)',
                        data: moys,
                        backgroundColor: moys.map(v => v >= 50
                            ? 'rgba(28,200,138,0.85)'
                            : 'rgba(231,74,59,0.85)'),
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: { label: c => ' ' + c.parsed.y + '%' }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true, max: 100,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { callback: v => v + '%' }
                        }
                    },
                    // Ligne seuil 50% via annotation plugin (optionnel)
                    animation: { duration: 1800, easing: 'easeInOutCubic' },
                    animations: { y: { from: 0 }, x: { delay: ctx => ctx.dataIndex * 60 } }
                }
            });
            // Dessiner manuellement la ligne 50%
            const plugin50 = {
                id: 'line50',
                afterDraw(chart) {
                    const { ctx, chartArea: { top, right, bottom, left, width, height }, scales: { y } } = chart;
                    const y50 = y.getPixelForValue(50);
                    ctx.save();
                    ctx.setLineDash([6, 4]);
                    ctx.strokeStyle = 'rgba(246,194,62,0.9)';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(left, y50); ctx.lineTo(right, y50);
                    ctx.stroke();
                    ctx.setLineDash([]);
                    ctx.fillStyle = '#f6c23e';
                    ctx.font = 'bold 10px Segoe UI';
                    ctx.fillText('Seuil 50%', right - 60, y50 - 4);
                    ctx.restore();
                }
            };
            Chart.register(plugin50);
        })();

        // ─────────────────────────────────────────────
        // 10. ACADÉMIQUE — Donut réussite globale
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('acadDonut');
            if (!el) return;
            new Chart(el, {
                type: 'doughnut',
                data: {
                    labels: ['Passe', 'Repêchage', 'Double'],
                    datasets: [{
                        data: [<?= $totalPasse ?>, <?= $totalRep ?>, <?= $totalDouble ?>],
                        backgroundColor: [
                            'rgba(28,200,138,.88)',
                            'rgba(246,194,62,.88)',
                            'rgba(231,74,59,.88)'
                        ],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverOffset: 12
                    }]
                },
                options: {
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            callbacks: {
                                label: c => ' ' + c.label + ' : ' + c.parsed + ' élèves'
                                    + (<?= $totalAvecNotes ?> > 0
                                        ? ' (' + Math.round(c.parsed / <?= $totalAvecNotes ?> * 100) + '%)'
                                        : '')
                            }
                        }
                    },
                    animation: { animateRotate: true, duration: 1600 }
                }
            });
        })();

        // ─────────────────────────────────────────────
        // 11. ACADÉMIQUE — Barres empilées par classe
        // ─────────────────────────────────────────────
        (function () {
            const el = document.getElementById('acadStackChart');
            if (!el) return;
            new Chart(el, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($acadLabels) ?>,
                    datasets: [
                        {
                            label: 'Passe',
                            data: <?= json_encode($acadPasse) ?>,
                            backgroundColor: 'rgba(28,200,138,.85)',
                            borderRadius: 4
                        },
                        {
                            label: 'Repêchage',
                            data: <?= json_encode($acadRep) ?>,
                            backgroundColor: 'rgba(246,194,62,.85)',
                            borderRadius: 4
                        },
                        {
                            label: 'Double',
                            data: <?= json_encode($acadDouble) ?>,
                            backgroundColor: 'rgba(231,74,59,.85)',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            backgroundColor: 'rgba(20,20,40,.92)',
                            padding: 10,
                            callbacks: {
                                afterBody: items => {
                                    const total = items.reduce((s, i) => s + i.parsed.y, 0);
                                    return ['─────────', 'Total : ' + total + ' élèves'];
                                }
                            }
                        }
                    },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { precision: 0 }
                        }
                    },
                    animations: { y: { from: 0 }, x: { delay: ctx => ctx.dataIndex * 60 } }
                }
            });
        })();

    }); // end DOMContentLoaded

    // ─────────────────────────────────────────────
    // TOP STUDENTS CAROUSEL — vanilla JS
    // ─────────────────────────────────────────────
    (function () {
        const total = <?= count($top5) + 1 ?>; // intro + students
        let current = 0;
        let timer = null;

        function showSlide(n) {
            document.querySelectorAll('.top-slide').forEach((s, i) => {
                s.classList.toggle('active', i === n);
            });
            document.querySelectorAll('.top-dot').forEach((d, i) => {
                d.classList.toggle('active', i === n);
            });
            current = n;
        }

        function autoPlay() {
            timer = setInterval(() => {
                showSlide((current + 1) % total);
            }, 4000);
        }

        window.topCarouselMove = function (dir) {
            clearInterval(timer);
            showSlide((current + dir + total) % total);
            autoPlay();
        };

        window.topCarouselGo = function (n) {
            clearInterval(timer);
            showSlide(n);
            autoPlay();
        };

        // Démarrer l'autoplay
        autoPlay();
    })();
</script>

<?php include_once("footer.php"); ?>