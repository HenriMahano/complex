<?php
session_start();
require_once("permission.php");
protectPage(['Comptable']);
require_once("config.php");

$paymentObj = new payment();
$expenseObj = new expense();

$date1 = $_GET['date1'] ?? null;
$date2 = $_GET['date2'] ?? null;

$payments = [];
$expenses = [];
$totalPayments = 0;
$totalExpenses = 0;
$balance = 0;
$totalsByPaymentMotif = [];
$totalsByExpenseMotif = [];

if ($date1 && $date2) {
    $payments = $paymentObj->getPaymentsReportdater($date1, $date2);
    $expenses = $expenseObj->getExpensesReportByDate($date1, $date2);

    foreach ($payments as $p) {
        $totalPayments += $p['p_amount'];
        $motif = $p['payment_motif'] ?? 'Inconnu';
        if (!isset($totalsByPaymentMotif[$motif])) $totalsByPaymentMotif[$motif] = 0;
        $totalsByPaymentMotif[$motif] += $p['p_amount'];
    }
    foreach ($expenses as $e) {
        $totalExpenses += $e['eamount'];
        $motif = $e['expense_motif'] ?? 'Inconnu';
        if (!isset($totalsByExpenseMotif[$motif])) $totalsByExpenseMotif[$motif] = 0;
        $totalsByExpenseMotif[$motif] += $e['eamount'];
    }
    $balance = $totalPayments - $totalExpenses;
}

include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a; --gold:#e8a020;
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

.filter-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:20px 24px;
    margin:0 16px 24px;
    box-shadow:0 1px 6px rgba(26,39,68,.05);
}
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px; }
.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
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

/* KPI cards */
.kpi-grid {
    display:grid; grid-template-columns:repeat(3,1fr); gap:14px;
    margin:0 16px 24px;
}
@media(max-width:700px){ .kpi-grid { grid-template-columns:1fr; } }
.kpi-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:18px 20px; position:relative; overflow:hidden;
}
.kpi-card::before { content:''; position:absolute; left:0; top:0; bottom:0; width:4px; }
.kpi-green::before { background:var(--green); }
.kpi-red::before   { background:var(--red); }
.kpi-navy::before  { background:var(--navy); }
.kpi-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--muted); margin-bottom:8px; }
.kpi-value { font-size:24px; font-weight:800; letter-spacing:-.5px; font-family:'Courier New',monospace; }
.kpi-value.green { color:var(--green); }
.kpi-value.red   { color:var(--red); }
.kpi-value.navy  { color:var(--navy); }
.kpi-icon-wrap {
    position:absolute; right:16px; top:50%; transform:translateY(-50%);
    width:42px; height:42px; border-radius:50%;
    display:flex; align-items:center; justify-content:center; font-size:18px;
}
.kpi-icon-green { background:rgba(27,170,114,.15); color:var(--green); }
.kpi-icon-red   { background:rgba(224,58,58,.15); color:var(--red); }
.kpi-icon-navy  { background:rgba(26,39,68,.1); color:var(--navy); }

/* Report */
.report-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.05); margin:0 16px 32px;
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

.section-title {
    padding:14px 24px; font-size:12px; font-weight:800;
    text-transform:uppercase; letter-spacing:.6px; color:var(--navy);
    border-bottom:1px solid var(--border); background:#f8faff;
}
.section-title i { margin-right:6px; }

.report-body { padding:0; }

.report-table { width:100%; border-collapse:collapse; font-size:13px; }
.report-table thead tr { background:var(--navy); }
.report-table thead th { 
    padding:10px 14px; color:#fff; font-size:11px; font-weight:700; 
    text-transform:uppercase; letter-spacing:.5px; text-align:left;
}
.report-table thead th:last-child { text-align:right; }
.report-table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
.report-table tbody tr:hover { background:#f5f7ff; }
.report-table tbody td { padding:9px 14px; color:var(--text); }
.report-table .amount { text-align:right; font-weight:700; font-family:'Courier New',monospace; }
.report-table .amount.green { color:var(--green); }
.report-table .amount.red { color:var(--red); }
.row-total { background:#f8faff; font-weight:700; }
.row-total td { color:var(--navy); }
.row-grand { background:linear-gradient(135deg, var(--navy) 0%, #2d4a9e 100%); }
.row-grand td { color:#fff !important; font-weight:800; padding:10px 14px; }
.empty-row { text-align:center; padding:20px; color:var(--muted); }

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
    /* Masquer tous les éléments non imprimables */
    .no-print {
        display: none !important;
    }
    
    /* Masquer la scrollbar */
    ::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    
    /* Masquer le footer */
    footer, .footer, #footer, .app-footer, .main-footer, .site-footer {
        display: none !important;
    }

    /* Réinitialiser le body */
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

    /* Zone d'impression */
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

    .report-body {
        padding: 0 !important;
    }

    /* Section title */
    .section-title {
        font-size: 11px !important;
        padding: 10px 20px !important;
        background: #f2f2f2 !important;
        color: #000 !important;
        border-bottom: 1px solid #000 !important;
    }

    /* Tableaux */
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

    .row-total {
        background: #f2f2f2 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .row-total td {
        color: #000 !important;
    }

    .row-grand {
        background: #000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .row-grand td {
        color: #fff !important;
        font-weight: 700 !important;
    }

    .amount.green { color: #008000 !important; }
    .amount.red { color: #ff0000 !important; }

    /* Signature */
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

    /* Configuration de la page */
    @page {
        size: A4 portrait;
        margin: 10mm 8mm 8mm 8mm;
    }

    /* Éviter les veuves et orphelins */
    p, h1, h2, h3, h4, h5, td, th {
        orphans: 3 !important;
        widows: 3 !important;
    }

    /* Forcer les sauts de page si nécessaire */
    .page-break {
        page-break-before: always !important;
        break-before: page !important;
    }
    
    /* Cacher tous les éléments de scroll */
    .table-responsive {
        overflow: visible !important;
    }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header no-print">
        <div>
            <h1><i class="fa fa-table" style="color:var(--accent);margin-right:10px;"></i>Rapport financier</h1>
            <span>Paiements et dépenses sur une période</span>
        </div>
        <?php if ($date1 && $date2): ?>
        <div class="header-actions">
            <a class="btn-pro btn-export" href="export_rap_fin.php?<?= http_build_query($_GET) ?>">
                <i class="fa fa-file-excel-o"></i> Export Excel
            </a>
            <button class="btn-pro btn-print" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="filter-card no-print">
        <form method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Date début</label>
                        <input type="date" name="date1" value="<?= $date1 ?>" class="field-control" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="margin-bottom:16px;">
                        <label class="field-label">Date fin</label>
                        <input type="date" name="date2" value="<?= $date2 ?>" class="field-control" required>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2 pb-4">
                    <button class="btn-filter"><i class="fa fa-search"></i> Filtrer</button> &nbsp;
                    <a href="daily_report.php" class="btn-reset">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>

    <?php if ($date1 && $date2): ?>

    <!-- KPI -->
    <div class="kpi-grid no-print">
        <div class="kpi-card kpi-green">
            <div class="kpi-label">Total paiements</div>
            <div class="kpi-value green">$<?= number_format($totalPayments, 2) ?></div>
            <div class="kpi-icon-wrap kpi-icon-green"><i class="fa fa-arrow-down"></i></div>
        </div>
        <div class="kpi-card kpi-red">
            <div class="kpi-label">Total dépenses</div>
            <div class="kpi-value red">$<?= number_format($totalExpenses, 2) ?></div>
            <div class="kpi-icon-wrap kpi-icon-red"><i class="fa fa-arrow-up"></i></div>
        </div>
        <div class="kpi-card kpi-navy">
            <div class="kpi-label">Solde</div>
            <div class="kpi-value navy">$<?= number_format($balance, 2) ?></div>
            <div class="kpi-icon-wrap kpi-icon-navy"><i class="fa fa-balance-scale"></i></div>
        </div>
    </div>

    <div class="report-card" id="printArea">

        <div class="report-letterhead">
            <img src="images/logo/logo_black.png" alt="Logo Institut">
            <div class="report-letterhead-center">
                <h2>Institut de Goma</h2>
                <p class="sub">B.P : 64 GOMA - RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                <div class="title">Rapport financier détaillé</div>
                <p class="meta">
                    Période du <?= date('d/m/Y', strtotime($date1)) ?> au <?= date('d/m/Y', strtotime($date2)) ?>
                    &nbsp;|&nbsp; Date d'impression : <?= date('d/m/Y H:i') ?>
                </p>
            </div>
            <img src="images/logo/logo_min_edu_nc.png" alt="Logo Ministère">
        </div>

        <div class="report-body">

            <!-- Paiements -->
            <div class="section-title"><i class="fa fa-arrow-down" style="color:var(--green);"></i>Paiements</div>
            <div class="table-responsive" style="overflow:visible !important;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:20%;">Élève</th>
                            <th style="width:12%;">Classe</th>
                            <th style="width:18%;">Motif</th>
                            <th style="width:12%;text-align:right;">Montant</th>
                            <th style="width:12%;">Caissier</th>
                            <th style="width:12%;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                            <tr><td colspan="6" class="empty-row">Aucun paiement</td></tr>
                        <?php endif; ?>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['fname'].' '.$p['lname'].' '.$p['sname']) ?></td>
                                <td><?= htmlspecialchars($p['class'].' '.$p['options']) ?></td>
                                <td><?= htmlspecialchars($p['payment_motif']) ?></td>
                                <td class="amount green">$<?= number_format($p['p_amount'], 2) ?></td>
                                <td style="color:var(--muted);font-size:11px;"><?= htmlspecialchars($p['cashier']) ?></td>
                                <td style="color:var(--muted);font-size:11px;white-space:nowrap;"><?= date('d/m/Y', strtotime($p['payment_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!empty($totalsByPaymentMotif)): ?>
                            <?php foreach ($totalsByPaymentMotif as $motif => $total): ?>
                                <tr class="row-total">
                                    <td colspan="3"><strong><?= htmlspecialchars($motif) ?></strong></td>
                                    <td class="amount">$<?= number_format($total, 2) ?></td>
                                    <td colspan="2"></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="row-grand">
                                <td colspan="3"><strong>TOTAL PAIEMENTS</strong></td>
                                <td class="amount">$<?= number_format($totalPayments, 2) ?></td>
                                <td colspan="2"></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Dépenses -->
            <div class="section-title" style="margin-top:10px;"><i class="fa fa-arrow-up" style="color:var(--red);"></i>Dépenses</div>
            <div class="table-responsive" style="overflow:visible !important;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:20%;">Motif</th>
                            <th style="width:30%;">Description</th>
                            <th style="width:15%;text-align:right;">Montant</th>
                            <th style="width:15%;">Caissier</th>
                            <th style="width:15%;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($expenses)): ?>
                            <tr><td colspan="5" class="empty-row">Aucune dépense</td></tr>
                        <?php endif; ?>
                        <?php foreach ($expenses as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['expense_motif']) ?></td>
                                <td style="color:var(--muted);font-size:12px;"><?= htmlspecialchars($e['description']) ?></td>
                                <td class="amount red">$<?= number_format($e['eamount'], 2) ?></td>
                                <td style="color:var(--muted);font-size:11px;"><?= htmlspecialchars($e['cashier']) ?></td>
                                <td style="color:var(--muted);font-size:11px;white-space:nowrap;"><?= date('d/m/Y', strtotime($e['edate'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!empty($totalsByExpenseMotif)): ?>
                            <?php foreach ($totalsByExpenseMotif as $motif => $total): ?>
                                <tr class="row-total">
                                    <td colspan="2"><strong><?= htmlspecialchars($motif) ?></strong></td>
                                    <td class="amount">$<?= number_format($total, 2) ?></td>
                                    <td colspan="2"></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="row-grand">
                                <td colspan="2"><strong>TOTAL DÉPENSES</strong></td>
                                <td class="amount">$<?= number_format($totalExpenses, 2) ?></td>
                                <td colspan="2"></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="signature-block">
                <div class="left">
                    <strong>Référence :</strong> RAP-<?= date('Ymd') ?>-<?= date('Hi') ?><br>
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
    <?php endif; ?>

</div>
</div>
<?php include_once("footer.php"); ?>