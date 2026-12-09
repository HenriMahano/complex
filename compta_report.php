<?php
session_start();
require_once("permission.php");
protectPage(['Comptable']);
require_once("config.php");

$studentObj = new student();
$feesObj    = new schoolfees();
$yearObj    = new schoolyear();
$classObj   = new classes();
$optionObj  = new option();
$paymentObj = new payment();
$motifObj   = new motifs();

$year_id   = $_GET['year_id']   ?? null;
$class_id  = $_GET['class_id']  ?? null;
$option_id = $_GET['option_id'] ?? null;
$motif_id  = $_GET['motif_id']  ?? null;

$activeYear = $yearObj->getActiveYear();
if (!$year_id) $year_id = $activeYear['id'];

$years   = $yearObj->fetchAll();
$classes = $classObj->getClassesWithOption();
$options = $optionObj->fetchAll();
$motifs  = $motifObj->fetchAll();

$payments = $paymentObj->getPaymentsReport($year_id, $class_id, $option_id, $motif_id);

$totals = [];
$grandTotal = 0;
foreach ($payments as $p) {
    $motif  = $p['name'] ?? 'Inconnu';
    $amount = $p['p_amount'] ?? 0;
    if (!isset($totals[$motif])) $totals[$motif] = 0;
    $totals[$motif] += $amount;
    $grandTotal += $amount;
}

$year_name = $class_name = $option_name = $motif_name = '';
if ($year_id)   foreach ($years as $y)   if ($y['id'] == $year_id)   { $year_name = $y['year']; break; }
if ($class_id)  foreach ($classes as $c) if ($c['id'] == $class_id)  { $class_name = $c['class']; break; }
if ($motif_id)  foreach ($motifs as $m)  if ($m['id'] == $motif_id)  { $motif_name = $m['name']; break; }
if ($option_id) foreach ($options as $o) if ($o['id'] == $option_id) { $option_name = $o['options']; break; }

include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --gold:#e8a020;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:24px;
    flex-wrap:wrap; gap:12px;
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

/* Filter */
.filter-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:20px 24px;
    margin:0 16px 24px;
    box-shadow:0 1px 6px rgba(26,39,68,.05);
}
.filter-card-title { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin-bottom:16px; }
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

/* Report card */
.report-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.05);
    margin:0 16px 32px;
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
.report-table thead th:last-child { text-align:right; }
.report-table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
.report-table tbody tr:hover { background:#f5f7ff; }
.report-table tbody td { padding:10px 14px; color:var(--text); }
.report-table .amount { text-align:right; font-weight:700; font-family:'Courier New',monospace; color:var(--green); }
.report-table .amount.green { color:var(--green); }
.empty-row { text-align:center; padding:28px; color:var(--muted); }

/* Totals */
.totals-section { padding:22px 28px; border-top:1px solid var(--border); }
.totals-title { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin-bottom:14px; }
.totals-grid { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:18px; }
.total-chip {
    background:#eef4ff; border:1px solid #c5d5f8; border-radius:8px;
    padding:10px 16px; font-size:13px; color:var(--navy);
}
.total-chip strong { display:block; font-size:15px; font-family:'Courier New',monospace; color:var(--accent); margin-top:2px; }
.grand-total {
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    border-radius:10px; padding:16px 20px;
    display:flex; align-items:center; justify-content:space-between;
}
.grand-total-label { color:rgba(255,255,255,.65); font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; }
.grand-total-value { color:#fff; font-size:24px; font-weight:800; font-family:'Courier New',monospace; }

/* Signature */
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
    .no-print, .page-header, .filter-card {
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
        max-width: 100% !important;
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

    .report-table thead th:last-child {
        text-align: right !important;
    }

    .report-table tbody td {
        padding: 4px 10px !important;
        font-size: 9px !important;
        border: 1px solid #000 !important;
        text-align: left !important;
    }

    .report-table tbody td.amount {
        text-align: right !important;
        font-family: 'Courier New', monospace !important;
    }

    .report-table tbody tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .totals-section {
        padding: 15px 20px !important;
    }

    .total-chip {
        background: #f2f2f2 !important;
        border: 1px solid #000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .total-chip strong {
        color: #000 !important;
    }

    .grand-total {
        background: #000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border-radius: 0 !important;
    }
    .grand-total-label { color: rgba(255,255,255,.7) !important; }
    .grand-total-value { color: #fff !important; }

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

    @page {
        size: A4 landscape;
        margin: 10mm 8mm 8mm 8mm;
    }

    p, h1, h2, h3, h4, h5, td, th {
        orphans: 3 !important;
        widows: 3 !important;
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
            <h1><i class="fa fa-coins" style="color:var(--accent);margin-right:10px;"></i>Rapport de comptabilité</h1>
            <span>Détail des paiements par filtre</span>
        </div>
        <div class="header-actions">
            <a class="btn-pro btn-export" href="export_compta.php?<?= http_build_query($_GET) ?>">
                <i class="fa fa-file-excel-o"></i> Export Excel
            </a>
            <button class="btn-pro btn-print" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    <!-- Filtre -->
    <div class="filter-card no-print">
        <div class="filter-card-title">
            <i class="fa fa-filter" style="margin-right:6px;color:var(--accent);"></i> Filtrer le rapport
        </div>
        <form method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Année</label>
                        <select name="year_id" class="field-control">
                            <option value="">— Année —</option>
                            <?php foreach ($years as $y): ?>
                                <option value="<?= $y['id'] ?>" <?= ($y['id']==$year_id)?'selected':'' ?>><?= htmlspecialchars($y['year']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Classe</label>
                        <select name="class_id" class="field-control">
                            <option value="">— Classe —</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($c['id']==$class_id)?'selected':'' ?>><?= htmlspecialchars($c['class'].' - '.$c['options']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Option</label>
                        <select name="option_id" class="field-control">
                            <option value="">— Option —</option>
                            <?php foreach ($options as $o): ?>
                                <option value="<?= $o['id'] ?>" <?= ($o['id']==$option_id)?'selected':'' ?>><?= htmlspecialchars($o['options']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Motif</label>
                        <select name="motif_id" class="field-control">
                            <option value="">— Motif —</option>
                            <?php foreach ($motifs as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= ($m['id']==$motif_id)?'selected':'' ?>><?= htmlspecialchars($m['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 d-flex gap-2">
                    <button type="submit" class="btn-filter"><i class="fa fa-search"></i> Filtrer</button>&nbsp;
                    <a href="compta_report.php" class="btn-reset">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Report -->
    <div class="report-card" id="printArea">

        <div class="report-letterhead">
            <img src="images/logo/logo_black.png" alt="Logo Institut">
            <div class="report-letterhead-center">
                <h2>Institut de Goma</h2>
                <p class="sub">B.P : 64 GOMA - RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                <div class="title">Rapport de comptabilité</div>
                <p class="meta">
                    Année scolaire : <?= htmlspecialchars($activeYear['year']) ?>
                    &nbsp;|&nbsp; Date d'impression : <?= date('d/m/Y H:i') ?>
                </p>
            </div>
            <img src="images/logo/logo_min_edu_nc.png" alt="Logo Ministère">
        </div>

        <div class="filter-summary">
            <strong>Filtres appliqués :</strong>
            Année : <strong><?= $year_id ? htmlspecialchars($year_name) : '—' ?></strong>
            <span class="sep">|</span>
            Classe : <strong><?= $class_id ? htmlspecialchars($class_name) : 'Toutes' ?></strong>
            <span class="sep">|</span>
            Option : <strong><?= $option_id ? htmlspecialchars($option_name) : 'Toutes' ?></strong>
            <span class="sep">|</span>
            Motif : <strong><?= $motif_id ? htmlspecialchars($motif_name) : 'Tous' ?></strong>
        </div>

        <div class="table-responsive" style="overflow:visible !important;">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width:18%;">Élève</th>
                        <th style="width:12%;">Classe</th>
                        <th style="width:15%;">Option</th>
                        <th style="width:18%;">Motif</th>
                        <th style="width:12%;text-align:right;">Montant</th>
                        <th style="width:12%;">Caissier</th>
                        <th style="width:13%;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr><td colspan="7" class="empty-row">Aucun paiement trouvé</td></tr>
                    <?php endif; ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['fname'].' '.$p['lname']) ?></strong></td>
                            <td><?= htmlspecialchars($p['class']) ?></td>
                            <td><?= htmlspecialchars($p['options']) ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td class="amount green">$<?= number_format($p['p_amount'], 4) ?></td>
                            <td style="color:var(--muted);font-size:12px;"><?= htmlspecialchars($p['cashier']) ?></td>
                            <td style="color:var(--muted);font-size:11px;white-space:nowrap;"><?= date('d/m/Y', strtotime($p['payment_date'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($totals)): ?>
        <div class="totals-section">
            <div class="totals-title">Totaux par motif</div>
            <div class="totals-grid">
                <?php foreach ($totals as $motif => $total): ?>
                    <div class="total-chip">
                        <?= htmlspecialchars($motif) ?>
                        <strong>$<?= number_format($total, 4) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="grand-total">
                <span class="grand-total-label">Total général</span>
                <span class="grand-total-value">$<?= number_format($grandTotal, 4) ?></span>
            </div>
        </div>
        <?php endif; ?>

        <div class="signature-block">
            <div class="left">
                <strong>Référence :</strong> RCP-<?= date('Ymd') ?>-<?= date('Hi') ?><br>
                <span style="font-size:10px;color:var(--muted);">Document généré automatiquement</span>
            </div>
            <div class="right">
                 <div style="font-size:10px;color:var(--muted);margin-top:2px;">Fait à Goma, le <?= date('d/m/Y') ?></div><br>
                <div class="line"></div>
                <div class="name"><?= htmlspecialchars($_SESSION['fname'].' '.$_SESSION['lname'].' '.$_SESSION['sname']) ?></div>
                <div class="role">Le Comptable</div>
                
            </div>
        </div>

    </div>
</div>
</div>

<?php include_once("footer.php"); ?>