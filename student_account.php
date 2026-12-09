<?php
session_start();
require_once("permission.php");
protectPage(['Eleve', 'Comptable']);
require_once("session_check.php");
include_once("head.php");
require_once("config.php");

$stuObj     = new student();
$paymentObj = new payment();
$feesObj    = new schoolfees();

if (isset($_SESSION['id']) || isset($_GET['s_id'])) {

    $student_id = $_GET['id'] ?? $_GET['s_id'] ?? $_SESSION['student_id'] ?? null;
    if (!$student_id) { header("Location: search"); exit; }
    $_SESSION['student_id'] = $student_id;

    $student = $stuObj->fetchOneByIdfin($student_id);
    if (!$student) { header("Location: search"); exit; }

    $class_id  = $student['class_id']  ?? null;
    $option_id = $student['option_id'] ?? null;

    $fees       = $feesObj->getStudentFees($class_id, $option_id);
    $payments   = $paymentObj->getStudentPayments($student['id']);
    $totalFees  = $feesObj->getTotalFees($student['class_id'], $student['option_id']);
    $totalPaid  = $paymentObj->getTotalPaid($student['id']);
    $balance    = $totalFees - $totalPaid;
    $feesstatus = $feesObj->getStudentFeesStatus($student['id'], $student['class_id'], $student['option_id']);

    // Regrouper les paiements par référence
    $paymentsGrouped = [];
    foreach ($payments as $payment) {
        $key = $payment['reference'] ?? 'SANS_REF';
        if (!isset($paymentsGrouped[$key])) {
            $paymentsGrouped[$key] = [
                'reference'    => $payment['reference'] ?? '—',
                'payment_date' => $payment['payment_date'],
                'total'        => 0,
                'count'        => 0,
                'items'        => []
            ];
        }
        $paymentsGrouped[$key]['items'][] = $payment;
        $paymentsGrouped[$key]['total'] += (float) $payment['p_amount'];
        $paymentsGrouped[$key]['count']++;
    }
    // Trier par date décroissante
    usort($paymentsGrouped, function($a, $b) {
        return strtotime($b['payment_date']) - strtotime($a['payment_date']);
    });
?>

<!-- ── Page loader ── -->
<div id="content-loader">
    <div class="loader-ring"></div>
</div>

<style>
:root {
    --navy:   #1a2744;
    --accent: #2f6de1;
    --green:  #1baa72;
    --gold:   #e8a020;
    --red:    #e03a3a;
    --purple: #7c3aed;
    --surface:#f5f7fb;
    --card:   #ffffff;
    --border: #dde3ef;
    --text:   #1c2333;
    --muted:  #6b7694;
    --radius: 10px;
}

/* Loader */
#content-loader {
    position: fixed; inset: 0; z-index: 9999;
    background: rgba(15,20,40,.55);
    display: flex; align-items: center; justify-content: center;
    transition: opacity .4s, visibility .4s;
}
#content-loader.hidden { opacity: 0; visibility: hidden; }
.loader-ring {
    width: 48px; height: 48px;
    border: 5px solid rgba(255,255,255,.2);
    border-top-color: var(--gold);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.midde_cont { background: var(--surface); min-height: auto; }

/* ── Toolbar ── */
.acct-toolbar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 28px;
    background: var(--card);
    border-bottom: 1px solid var(--border);
    margin-bottom: 24px;
    flex-wrap: wrap; gap: 12px;
}
.acct-toolbar-title { font-size: 16px; font-weight: 700; color: var(--navy); }
.acct-toolbar-actions { display: flex; gap: 8px; align-items: center; }

/* ── Buttons ── */
.btn-pro {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 16px; border-radius: 7px;
    font-size: 13px; font-weight: 600;
    border: none; cursor: pointer;
    transition: opacity .15s, transform .1s;
    text-decoration: none;
}
.btn-pro:active { transform: scale(.97); }
.btn-pay    { background: var(--accent); color: #fff; }
.btn-pay:hover { opacity: .88; color: #fff; }
.btn-close  { background: #fff0f0; color: var(--red); border: 1px solid #f5c0c0; }
.btn-close:hover { background: #ffe0e0; }
.btn-receipt { background: #fff8ec; color: #9a6000; border: 1px solid #f0c060; font-size: 12px; padding: 6px 10px; }
.btn-receipt:hover { background: #fff0d0; }
.btn-receipt-group {
    background: linear-gradient(135deg, #1a2744, #2d4a9e);
    color: #fff;
    border: none;
    font-size: 11px;
    padding: 6px 14px;
    border-radius: 20px;
}
.btn-receipt-group:hover { background: linear-gradient(135deg, #2d4a9e, #1a2744); color: #fff; }
.btn-toggle {
    background: #eef4ff; color: var(--accent); border: 1px solid #c5d5f8;
    font-size: 11px; padding: 4px 10px; border-radius: 20px;
}
.btn-toggle:hover { background: #dde8ff; }

/* ── Profile strip ── */
.profile-strip {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px 24px;
    display: flex; align-items: center; gap: 18px;
    margin: 0 16px 20px; flex-wrap: wrap;
}
.profile-strip img {
    width: 60px; height: 60px; border-radius: 50%;
    object-fit: cover; border: 2px solid var(--border);
    flex-shrink: 0;
}
.profile-strip-info { flex: 1; min-width: 180px; }
.profile-strip-name { font-size: 17px; font-weight: 800; color: var(--navy); margin: 0 0 3px; }
.profile-strip-meta { font-size: 13px; color: var(--muted); }
.profile-strip-meta strong { color: var(--text); }
.profile-strip-badge {
    display: inline-block; background: #eef4ff;
    color: var(--accent); border: 1px solid #c5d5f8;
    border-radius: 20px; padding: 2px 12px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .4px; margin-top: 4px;
}

/* ── KPI cards ── */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin: 0 16px 20px;
}
@media (max-width:700px) { .kpi-grid { grid-template-columns: 1fr; } }
.kpi-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    position: relative; overflow: hidden;
}
.kpi-card::before {
    content: '';
    position: absolute; left: 0; top: 0; bottom: 0;
    width: 4px; border-radius: var(--radius) 0 0 var(--radius);
}
.kpi-gold::before  { background: var(--gold); }
.kpi-green::before { background: var(--green); }
.kpi-purple::before{ background: var(--purple); }
.kpi-red::before   { background: var(--red); }
.kpi-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--muted); margin-bottom: 8px; }
.kpi-value { font-size: 26px; font-weight: 800; color: var(--navy); letter-spacing: -.5px; }
.kpi-icon-wrap {
    position: absolute;
    right: 16px; top: 50%;
    transform: translateY(-50%);
    width: 44px; height: 44px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.kpi-icon-gold { background: rgba(232,160,32,.15); color: var(--gold); }
.kpi-icon-green { background: rgba(27,170,114,.15); color: var(--green); }
.kpi-icon-purple { background: rgba(124,58,237,.15); color: var(--purple); }
.kpi-icon-red { background: rgba(224,58,58,.15); color: var(--red); }

@media (max-width: 768px) {
    .kpi-grid { grid-template-columns: 1fr; gap: 10px; }
    .kpi-card { padding: 14px 16px; display: flex; align-items: center; gap: 14px; }
    .kpi-icon-wrap { position: static; transform: none; width: 40px; height: 40px; font-size: 18px; flex-shrink: 0; }
    .kpi-label { margin-bottom: 2px; }
    .kpi-value { font-size: 20px; }
}

/* ── Section card ── */
.section-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 6px rgba(26,39,68,.05);
}
.section-head {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    font-size: 12px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .6px;
    color: var(--navy);
    display: flex; align-items: center; justify-content: space-between;
}
.section-head small { font-weight: 400; color: var(--muted); font-size: 11px; text-transform: none; }

/* ── Tables ── */
.pro-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.pro-table thead tr { background: var(--navy); }
.pro-table thead th {
    padding: 11px 14px; color: #fff;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px; text-align: left;
}
.pro-table tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
.pro-table tbody tr:last-child { border-bottom: none; }
.pro-table tbody tr:hover { background: #f0f4ff; }
.pro-table tbody td { padding: 10px 14px; color: var(--text); vertical-align: middle; }

/* ── Grouped payment rows ── */
.payment-group-row {
    cursor: pointer;
    background: #f7f9fd;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}
.payment-group-row:hover { background: #eef2fb; }
.payment-group-row td:first-child { text-align: center; width: 30px; }

.payment-group-caret {
    color: var(--accent);
    font-size: 11px;
    transition: transform .2s;
    display: inline-block;
}
.payment-group-caret.open { transform: rotate(90deg); }

.payment-detail-row {
    background: #fff;
    border-bottom: 1px solid #f0f2f7;
}
.payment-detail-row:hover { background: #fafbff; }
.payment-detail-row td { padding-left: 48px !important; }

.group-hidden { display: none !important; }

.badge-paid    { background: #e6f9f0; color: #0e7044; border-radius: 20px; padding: 3px 10px; font-size: 11px; font-weight: 700; }
.badge-pending { background: #fff0f8; color: #9a1070; border-radius: 20px; padding: 3px 10px; font-size: 11px; font-weight: 700; }
.text-amount   { font-weight: 700; font-family: 'Courier New', monospace; font-size: 13px; }
.text-green { color: var(--green); }
.text-red   { color: var(--red); }

.payment-ref-badge {
    font-size: 12px; font-weight: 700; font-family: 'Courier New', monospace;
    background: #f0f4ff; color: var(--accent); border: 1px solid #c5d5f8;
    border-radius: 6px; padding: 2px 10px;
    display: inline-block;
}

/* ── Scroll pour l'historique ── */
.history-scroll {
    max-height: 400px;
    overflow-y: auto;
    overflow-x: hidden;
}
.history-scroll::-webkit-scrollbar {
    width: 6px;
}
.history-scroll::-webkit-scrollbar-track {
    background: #f0f2f7;
    border-radius: 3px;
}
.history-scroll::-webkit-scrollbar-thumb {
    background: var(--accent);
    border-radius: 3px;
}
.history-scroll::-webkit-scrollbar-thumb:hover {
    background: var(--navy);
}

/* ── Modal ── */
.modal-content { border: none; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.18); }

.modal-header-pro {
    background: linear-gradient(135deg, var(--navy) 0%, #2d4a9e 100%);
    padding: 20px 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.modal-header-left {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
}

.modal-student-avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,.3);
    object-fit: cover;
    flex-shrink: 0;
    background: #fff;
}

.modal-student-details h4 {
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.modal-student-details .modal-subtitle {
    color: rgba(255,255,255,.75);
    font-size: 12px;
    margin-top: 2px;
}

.modal-student-details .modal-subtitle .sep {
    margin: 0 6px;
}

.modal-header-pro .close {
    color: rgba(255,255,255,.7);
    font-size: 24px;
    background: none;
    border: none;
    cursor: pointer;
    line-height: 1;
    padding: 0 8px;
}
.modal-header-pro .close:hover { color: #fff; }

.modal-body { padding: 24px; }

.fees-table { width: 100%; border-collapse: collapse; font-size: 13.5px; margin-bottom: 16px; }
.fees-table thead tr { background: var(--navy); }
.fees-table thead th { padding: 10px 12px; color: #fff; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; text-align: left; }
.fees-table tbody tr { border-bottom: 1px solid var(--border); }
.fees-table tbody tr:last-child { border-bottom: none; }
.fees-table tbody td { padding: 10px 12px; color: var(--text); vertical-align: middle; }
.fees-table tbody tr.row-paid { background: #f0fdf7; }

.selected-zone {
    display: none;
    background: #f8faff;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 14px;
}
.selected-zone-title {
    font-size: 12px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .5px;
    color: var(--navy); margin: 0 0 12px;
}
.total-row {
    display: flex; justify-content: space-between; align-items: center;
    padding-top: 12px; margin-top: 12px; border-top: 1px solid var(--border);
}
.total-label { font-size: 13px; font-weight: 700; color: var(--muted); }
.total-value { font-size: 22px; font-weight: 800; color: var(--accent); }

.amount-field-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; }
.amount-field-name { flex: 1; min-width: 140px; }
.amount-field-name small { display: block; font-size: 11px; color: var(--muted); }
.amount-input-wrap { display: flex; align-items: center; border: 1.5px solid var(--border); border-radius: 7px; overflow: hidden; }
.amount-prefix { padding: 0 10px; background: #f0f1f5; font-weight: 700; color: var(--muted); font-size: 13px; height: 38px; display: flex; align-items: center; border-right: 1.5px solid var(--border); }
.amount-input-field { border: none; outline: none; padding: 0 10px; font-size: 14px; height: 38px; width: 110px; }
.amount-input-field:focus { box-shadow: none; }

.btn-confirm {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 11px 22px; border-radius: 8px;
    background: var(--green); color: #fff;
    font-size: 14px; font-weight: 700;
    border: none; cursor: pointer; float: right;
    transition: opacity .15s;
}
.btn-confirm:hover { opacity: .88; }
.btn-confirm:disabled { opacity: .45; cursor: not-allowed; }

.modal-footer-pro {
    padding: 14px 24px; border-top: 1px solid var(--border);
    background: var(--surface); text-align: center;
}
.modal-footer-pro img { height: 26px; width: auto; }

.empty-state {
    text-align: center; padding: 30px; color: var(--muted);
}
.empty-state i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .4; }
</style>

<script>
window.addEventListener("load", () => {
    const loader = document.getElementById("content-loader");
    loader.classList.add("hidden");
    setTimeout(() => loader.style.display = "none", 400);
});
</script>

<div class="midde_cont">
    <div class="container-fluid px-0">

        <?php include_once("alerts.php"); ?>

        <!-- Toolbar -->
        <div class="acct-toolbar">
            <span class="acct-toolbar-title">
                <i class="fa fa-wallet" style="color:var(--accent);margin-right:8px;"></i>
                Compte Numéro : <?= htmlspecialchars($student['matricule']) ?>
            </span>
            <div class="acct-toolbar-actions">
                <?php if (hasRoleBtn(['Comptable'])): ?>
                    <button class="btn-pro btn-pay model_bt" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-wallet"></i> Payer
                    </button>
                <?php endif; ?>
                <a class="btn-pro btn-close" href="logout_student.php"
                   onclick="return confirmer(event, this, 'Quitter ?', 'Voulez-vous fermer ce compte ?', 'question')">
                    <i class="fa fa-sign-out"></i> Fermer le compte
                </a>
            </div>
        </div>

        <div class="px-3 px-md-4">

            <!-- Profile strip -->
            <div class="profile-strip">
                <img src="images/student/<?= htmlspecialchars($student['image']) ?>"
                     alt="<?= htmlspecialchars($student['matricule']) ?>">
                <div class="profile-strip-info">
                    <div class="profile-strip-name">
                        <?= htmlspecialchars($student['fname'].' '.$student['lname'].' '.$student['sname']) ?>
                    </div>
                    <div class="profile-strip-meta">
                        Matricule : <strong><?= htmlspecialchars($student['matricule']) ?></strong>
                    </div>
                    <span class="profile-strip-badge">
                        <?= htmlspecialchars($student['class']) ?> — <?= htmlspecialchars($student['options']) ?>
                    </span>
                </div>
            </div>

            <!-- KPI -->
            <div class="kpi-grid">
                <div class="kpi-card kpi-gold">
                    <div class="kpi-label">Total des frais</div>
                    <div class="kpi-value">$<?= number_format($totalFees, 4) ?></div>
                    <div class="kpi-icon-wrap kpi-icon-gold">
                        <i class="fa fa-file-invoice-dollar"></i>
                    </div>
                </div>
                <div class="kpi-card kpi-green">
                    <div class="kpi-label">Frais payés</div>
                    <div class="kpi-value">$<?= number_format($totalPaid, 4) ?></div>
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa fa-check-circle"></i>
                    </div>
                </div>
                <div class="kpi-card <?= $balance > 0 ? 'kpi-purple' : 'kpi-green' ?>">
                    <div class="kpi-label">Reste à payer</div>
                    <div class="kpi-value <?= $balance > 0 ? 'text-red' : 'text-green' ?>">
                        $<?= number_format($balance, 4) ?>
                    </div>
                    <div class="kpi-icon-wrap <?= $balance > 0 ? 'kpi-icon-purple' : 'kpi-icon-green' ?>">
                        <i class="fa fa-<?= $balance > 0 ? 'clock' : 'check-double' ?>"></i>
                    </div>
                </div>
            </div>

            <!-- Tables row -->
            <div class="row" style="margin:0;">

                <!-- Statut frais -->
                <div class="col-md-6 mb-4 pl-0">
                    <div class="section-card">
                        <div class="section-head">Statut de paiement</div>
                        <div class="table-responsive">
                            <table class="pro-table">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Montant</th>
                                        <th>Payé</th>
                                        <th>Reste</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($fees)): ?>
                                        <?php foreach ($feesstatus as $f): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($f['name']) ?></td>
                                                <td class="text-amount">$<?= number_format($f['total_fees'], 4) ?></td>
                                                <td class="text-amount text-green">$<?= number_format($f['total_paid'], 4) ?></td>
                                                <td>
                                                    <?php if ($f['reste'] <= 0): ?>
                                                        <span class="badge-paid">$<?= number_format($f['reste'],4) ?> ✓</span>
                                                    <?php else: ?>
                                                        <span class="badge-pending">$<?= number_format($f['reste'],4) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:24px;">Aucun frais configuré</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Historique paiements GROUPÉ PAR RÉFÉRENCE AVEC SCROLL -->
                <div class="col-md-6 mb-4 pr-0">
                    <div class="section-card">
                        <div class="section-head">
                            Historique des paiements
                            <small><?= count($paymentsGrouped) ?> transaction(s) · <?= count($payments) ?> paiement(s)</small>
                        </div>
                        <div class="history-scroll">
                            <table class="pro-table">
                                <thead>
                                    <tr>
                                        <th style="width:30px;"></th>
                                        <th>Référence</th>
                                        <th>Montant total</th>
                                        <th>Date</th>
                                        <?php if (hasRoleBtn(['Comptable'])): ?><th style="text-align:center;">Action</th><?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($paymentsGrouped)): ?>
                                        <?php foreach ($paymentsGrouped as $index => $group): 
                                            $groupId = 'paygroup-' . $index;
                                            $totalAmount = $group['total'];
                                            $totalCount = $group['count'];
                                            $ref = $group['reference'];
                                        ?>
                                            <!-- Ligne groupe -->
                                            <tr class="payment-group-row" data-group="<?= $groupId ?>">
                                                <td>
                                                    <i class="fa fa-chevron-right payment-group-caret" data-group="<?= $groupId ?>"></i>
                                                </td>
                                                <td>
                                                    <span class="payment-ref-badge">
                                                        <i class="fa fa-ticket" style="margin-right:4px;"></i>
                                                        <?= htmlspecialchars($ref) ?>
                                                    </span>
                                                    <div style="font-size:11px;color:var(--muted);margin-top:2px;">
                                                        <?= $totalCount ?> paiement(s)
                                                    </div>
                                                </td>
                                                <td class="text-amount text-green">$<?= number_format($totalAmount, 4) ?></td>
                                                <td style="font-size:12px;color:var(--muted);">
                                                    <?= date("d/m/Y H:i", strtotime($group['payment_date'])) ?>
                                                </td>
                                                <?php if (hasRoleBtn(['Comptable'])): ?>
                                                    <td style="text-align:center;">
                                                        <!-- ═══ BOUTON POUR IMPRIMER TOUTE LA RÉFÉRENCE ═══ -->
                                                        <a class="btn-pro btn-receipt-group" 
                                                           href="receipt_group.php?reference=<?= urlencode($ref) ?>&student_id=<?= $student['id'] ?>"
                                                           target="_blank"
                                                           onclick="return confirmer(event, this, 'Imprimer la référence ?', 'Imprimer le reçu pour la référence <?= htmlspecialchars($ref) ?> (<?= $totalCount ?> paiement<?= $totalCount > 1 ? 's' : '' ?>).', 'question')">
                                                            <i class="fa fa-print"></i> Imprimer.
                                                        </a>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>

                                            <!-- Lignes détail -->
                                            <?php foreach ($group['items'] as $payment): ?>
                                                <tr class="payment-detail-row <?= $groupId ?> group-hidden">
                                                    <td></td>
                                                    <td colspan="<?= hasRoleBtn(['Comptable']) ? 4 : 3 ?>">
                                                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;font-size:13px;">
                                                            <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:50px;">
                                                                <i class="fa fa-credit-card" style="color:var(--accent);margin-right:4px;"></i>
                                                                Paiement
                                                            </span>
                                                            <span style="font-weight:500;"><?= htmlspecialchars($payment['motif_name']) ?></span>
                                                            <span class="text-amount text-green">$<?= number_format($payment['p_amount'], 4) ?></span>
                                                            <span style="font-size:12px;color:var(--muted);">
                                                                <i class="fa fa-calendar" style="margin-right:3px;"></i>
                                                                <?= date("d/m/Y H:i", strtotime($payment['payment_date'])) ?>
                                                            </span>
                                                            
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">
                                            <i class="fa fa-inbox" style="font-size:28px;display:block;margin-bottom:8px;opacity:.4;"></i>
                                            Aucun paiement enregistré
                                        </td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL PAIEMENT AVEC IMAGE DE L'ÉLÈVE ══ -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-pro">
                <div class="modal-header-left">
                    <img src="images/student/<?= htmlspecialchars($student['image']) ?>" 
                         alt="<?= htmlspecialchars($student['matricule']) ?>"
                         class="modal-student-avatar">
                    <div class="modal-student-details">
                        <h4>
                            <i class="fa fa-wallet" style="margin-right:8px;"></i>
                            <?= htmlspecialchars($student['fname'].' '.$student['lname']) ?>
                        </h4>
                        <div class="modal-subtitle">
                            Matricule : <?= htmlspecialchars($student['matricule']) ?>
                            <span class="sep">|</span>
                            <?= htmlspecialchars($student['class']) ?>
                            <?= !empty($student['options']) ? '— '.htmlspecialchars($student['options']) : '' ?>
                        </div>
                    </div>
                </div>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form action="paymentprocess.php" method="POST" id="payForm">
                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">

                    <div class="table-responsive">
                        <table class="fees-table" id="feesTable">
                            <thead>
                                <tr>
                                    <th style="width:36px;">
                                        <input type="checkbox" id="checkAll" title="Tout sélectionner"
                                               style="accent-color:var(--accent);">
                                    </th>
                                    <th>Motif</th>
                                    <th>Total</th>
                                    <th>Payé</th>
                                    <th>Reste</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($feesstatus as $f):
                                    $reste = max(0, $f['reste']);
                                ?>
                                <tr class="<?= $reste <= 0 ? 'row-paid' : '' ?>">
                                    <td>
                                        <?php if ($reste > 0): ?>
                                            <input type="checkbox" class="fee-check"
                                                   name="fees_ids[]" value="<?= (int)$f['id'] ?>"
                                                   data-reste="<?= number_format((float)$reste, 4, '.', '') ?>"
                                                   data-name="<?= htmlspecialchars($f['name'], ENT_QUOTES) ?>"
                                                   onchange="updateTotal()"
                                                   style="accent-color:var(--accent);">
                                        <?php else: ?>
                                            <i class="fa fa-check" style="color:var(--green);"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($f['name']) ?>
                                        <?php if ($reste <= 0): ?>
                                            <span class="badge-paid" style="margin-left:6px;">Soldé</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-amount">$<?= number_format($f['total_fees'], 4) ?></td>
                                    <td class="text-amount text-green">$<?= number_format($f['total_paid'], 4) ?></td>
                                    <td class="text-amount <?= $reste > 0 ? 'text-red' : 'text-green' ?>">
                                        $<?= number_format($reste, 4) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="selectedZone" class="selected-zone">
                        <div class="selected-zone-title"><i class="fa fa-list" style="margin-right:6px;"></i>Montants à régler</div>
                        <div id="amountInputs"></div>
                        <div class="total-row">
                            <span class="total-label">Total à payer</span>
                            <span class="total-value" id="totalDisplay">$0.0000</span>
                        </div>
                    </div>

                    <button type="submit" name="pay" id="payBtn" class="btn-confirm" disabled>
                        <i class="fa fa-check"></i> Payer
                    </button>
                </form>
            </div>

            <div class="modal-footer-pro">
                <img src="images/logo/logo_black.png" alt="logo">
            </div>

        </div>
    </div>
</div>

<script>
// Gestion des clics sur les lignes de groupe (accordéon)
$(document).on('click', '.payment-group-row', function() {
    var groupId = $(this).data('group');
    var caret = $('.payment-group-caret[data-group="' + groupId + '"]');
    var detailRows = $('.payment-detail-row.' + groupId);
    
    var isOpen = caret.hasClass('open');
    
    if (isOpen) {
        detailRows.addClass('group-hidden');
        caret.removeClass('open');
    } else {
        detailRows.removeClass('group-hidden');
        caret.addClass('open');
    }
});

document.getElementById('checkAll').addEventListener('change', function () {
    document.querySelectorAll('.fee-check').forEach(cb => { cb.checked = this.checked; });
    updateTotal();
});

function updateTotal() {
    const checked = [...document.querySelectorAll('.fee-check:checked')];
    const zone    = document.getElementById('selectedZone');
    const payBtn  = document.getElementById('payBtn');
    const inputs  = document.getElementById('amountInputs');

    if (!checked.length) { zone.style.display = 'none'; payBtn.disabled = true; return; }

    zone.style.display = 'block';
    payBtn.disabled = false;

    inputs.innerHTML = checked.map(cb => {
        const name  = cb.getAttribute('data-name');
        const reste = parseFloat(cb.getAttribute('data-reste') || 0).toFixed(3);
        const fid   = cb.value;
        return `<div class="amount-field-row">
            <div class="amount-field-name">
                <strong style="font-size:13px;">${name}</strong>
                <small>Reste dû : $${reste}</small>
            </div>
            <div class="amount-input-wrap">
                <span class="amount-prefix">$</span>
                <input type="number" name="amounts[${fid}]"
                       class="amount-input-field"
                       step="0.001" min="0.001" max="${reste}" placeholder="0.000"
                       oninput="recalcTotal()" required>
            </div>
        </div>`;
    }).join('');

    recalcTotal();
}

function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.amount-input-field').forEach(inp => { total += parseFloat(inp.value) || 0; });
    document.getElementById('totalDisplay').textContent = '$' + total.toFixed(3);
}

function confirmer(e, el, title, msg, icon) {
    e.preventDefault();
    Swal.fire({ title, text: msg, icon, showCancelButton: true, confirmButtonText: 'Oui', cancelButtonText: 'Annuler', confirmButtonColor: '#2f6de1' })
        .then(r => { if (r.isConfirmed) window.location.href = el.href; });
    return false;
}
</script>

<?php
    include_once("footer.php");
} else {
    header("Location: search");
}
?>