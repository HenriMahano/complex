<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','Comptable']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$paymentObj = new payment();
$payments   = $paymentObj->getAllPayments();

// Regrouper les paiements par référence
$paymentsGrouped = [];
foreach ($payments as $payment) {
    $key = $payment['reference'];
    if (!isset($paymentsGrouped[$key])) {
        $paymentsGrouped[$key] = [
            'reference'    => $payment['reference'],
            'payment_date' => $payment['payment_date'],
            'student'      => $payment['fname'] . ' ' . $payment['lname'],
            'matricule'    => $payment['matricule'],
            'class'        => $payment['class'],
            'options'      => $payment['options'],
            'cashier'      => $payment['cashier'],
            'total'        => 0,
            'count'        => 0,
            'items'        => []
        ];
    }
    $paymentsGrouped[$key]['items'][] = $payment;
    $paymentsGrouped[$key]['total'] += (float) $payment['p_amount'];
    $paymentsGrouped[$key]['count']++;
}
// Convertir en tableau indexé et trier par date décroissante
usort($paymentsGrouped, function($a, $b) {
    return strtotime($b['payment_date']) - strtotime($a['payment_date']);
});

// Pagination
$totalTransactions = count($paymentsGrouped);
$perPage = 25;
$totalPages = ceil($totalTransactions / $perPage);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
$offset = ($page - 1) * $perPage;
$currentPageItems = array_slice($paymentsGrouped, $offset, $perPage);

// Calcul du total général
$grandTotal = array_sum(array_column($payments, 'p_amount'));

// DEBUG: Afficher les variables de pagination (à supprimer après test)
// var_dump($totalTransactions, $perPage, $totalPages, $page);
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.card-pro {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.card-head {
    padding:16px 24px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
}
.card-head h2 { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin:0; }

.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }

.fee-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.fee-table thead tr { background:var(--navy); }
.fee-table thead th {
    padding:12px 14px; color:#fff; font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.5px; text-align:left; white-space:nowrap;
}

.payment-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.payment-group-row:hover { background:#eef2fb; }
.payment-group-row td:first-child { text-align:center; }

.payment-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.payment-group-caret.open { transform:rotate(90deg); }

.payment-group-ref {
    font-size:13px; font-weight:700; font-family:'Courier New',monospace;
    background:#f0f4ff; color:var(--accent); border:1px solid #c5d5f8;
    border-radius:6px; padding:4px 12px;
    display:inline-block;
}
.payment-group-name { font-size:13.5px; color:var(--navy); }
.payment-group-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.payment-group-amount { font-weight:700; font-family:'Courier New',monospace; color:var(--green); }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }

.group-hidden { display: none !important; }

.amount-cell { font-weight:700; font-family:'Courier New',monospace; color:var(--green); }
.badge-motif {
    display:inline-block; background:#eef4ff; color:var(--accent);
    border:1px solid #c5d5f8; border-radius:20px;
    padding:2px 10px; font-size:11px; font-weight:700;
}

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }

/* Pagination styles */
.pagination-wrapper {
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 24px; background:#f8f9fc; border-top:1px solid var(--border);
    flex-wrap:wrap; gap:12px;
}
.pagination-wrapper .info {
    font-size:13px; color:var(--muted);
}
.pagination-wrapper .pagination-links {
    display:flex; gap:4px; flex-wrap:wrap;
}
.pagination-wrapper .pagination-links a,
.pagination-wrapper .pagination-links span {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:36px; height:36px; padding:0 10px;
    border:1px solid var(--border); border-radius:6px;
    font-size:13px; font-weight:600; color:var(--text);
    text-decoration:none; transition:all .15s;
}
.pagination-wrapper .pagination-links a:hover {
    background:var(--accent); color:#fff; border-color:var(--accent);
}
.pagination-wrapper .pagination-links .active {
    background:var(--accent); color:#fff; border-color:var(--accent);
    cursor:default;
}
.pagination-wrapper .pagination-links .disabled {
    opacity:.4; cursor:not-allowed;
}
.pagination-wrapper .pagination-links .disabled:hover {
    background:transparent; color:var(--text); border-color:var(--border);
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-history" style="color:var(--accent);margin-right:10px;"></i>Historique des paiements</h1>
            <span><?= count($payments) ?> paiement(s) enregistré(s) — <?= $totalTransactions ?> transaction(s)</span>
        </div>
        <span style="font-size:15px;font-weight:700;color:var(--green);">
            Total: $<?= number_format($grandTotal, 4) ?>
        </span>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Transactions groupées par référence</h2>
                <span style="font-size:13px;color:var(--muted);">
                    <?= $totalTransactions ?> transaction(s) · <?= count($payments) ?> paiement(s)
                </span>
            </div>
            <div style="padding:14px 24px;">
                <input type="text" id="paymentSearch" class="field-control" placeholder="Rechercher une référence, un élève, une classe ou un motif...">
            </div>
            <div class="table-responsive">
                <table class="fee-table" id="paymentTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Référence</th>
                            <th>Élève</th>
                            <th>Classe / Option</th>
                            <th>Montant</th>
                            <th>Date</th>
                            <th>Caissier</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php if (empty($currentPageItems)): ?>
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="fa fa-inbox"></i>
                                    Aucun paiement trouvé
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($currentPageItems as $index => $group): 
                                $groupId = 'pay-' . $offset . '-' . $index;
                                $searchData = htmlspecialchars(strtolower($group['reference'] . ' ' . $group['student'] . ' ' . $group['matricule'] . ' ' . $group['class'] . ' ' . $group['options'] . ' ' . $group['cashier']));
                                $totalAmount = $group['total'];
                                $totalCount = $group['count'];
                            ?>
                                <!-- Ligne d'en-tête de la transaction -->
                                <tr class="payment-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right payment-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <span class="payment-group-ref">
                                            <i class="fa fa-ticket" style="margin-right:6px;"></i>
                                            <?= htmlspecialchars($group['reference']) ?>
                                        </span>
                                        <div class="payment-group-sub">
                                            <?= $totalCount ?> paiement(s) · <?= date('d/m/Y H:i', strtotime($group['payment_date'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="payment-group-name">
                                            <?= htmlspecialchars($group['student']) ?>
                                        </strong>
                                        <div class="payment-group-sub">
                                            <i class="fa fa-id-card" style="margin-right:3px;"></i>
                                            <?= htmlspecialchars($group['matricule']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size:13px;color:var(--navy);font-weight:600;">
                                            <?= htmlspecialchars($group['class']) ?>
                                        </span>
                                        <div class="payment-group-sub">
                                            <?= htmlspecialchars($group['options']) ?>
                                        </div>
                                    </td>
                                    <td class="payment-group-amount">$<?= number_format($totalAmount, 4) ?></td>
                                    <td style="font-size:12px;color:var(--muted);white-space:nowrap;">
                                        <?= date('d/m/Y H:i', strtotime($group['payment_date'])) ?>
                                    </td>
                                    <td style="font-size:13px;color:var(--muted);">
                                        <i class="fa fa-user" style="margin-right:4px;color:var(--accent);"></i>
                                        <?= htmlspecialchars($group['cashier']) ?>
                                    </td>
                                </tr>

                                <!-- Lignes détail des paiements -->
                                <?php foreach ($group['items'] as $payment): 
                                    $detailSearch = $searchData . ' ' . strtolower($payment['name']);
                                ?>
                                    <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="6" style="padding-left:38px !important;">
                                            <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">
                                                <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:60px;">
                                                    <i class="fa fa-credit-card" style="color:var(--accent);margin-right:5px;"></i>
                                                    Paiement
                                                </span>
                                                <span class="badge-motif">
                                                    <i class="fa fa-tag" style="margin-right:4px;"></i>
                                                    <?= htmlspecialchars($payment['name']) ?>
                                                </span>
                                                <span class="amount-cell" style="font-size:14px;">
                                                    $<?= number_format($payment['p_amount'], 4) ?>
                                                </span>
                                                <span style="font-size:12px;color:var(--muted);">
                                                    <i class="fa fa-calendar" style="margin-right:3px;"></i>
                                                    <?= date('d/m/Y H:i', strtotime($payment['payment_date'])) ?>
                                                </span>
                                                <span style="font-size:12px;color:var(--muted);">
                                                    <i class="fa fa-user" style="margin-right:3px;"></i>
                                                    <?= htmlspecialchars($payment['cashier']) ?>
                                                </span>
                                                <?php if (!empty($payment['notes'])): ?>
                                                    <span style="font-size:12px;color:var(--muted);font-style:italic;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                        "<?= htmlspecialchars($payment['notes']) ?>"
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination-wrapper">
                <div class="info">
                    Affichage de <?= $offset + 1 ?> à <?= min($offset + $perPage, $totalTransactions) ?> sur <?= $totalTransactions ?> transactions
                </div>
                <div class="pagination-links">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>">
                            <i class="fa fa-chevron-left"></i>
                        </a>
                    <?php else: ?>
                        <span class="disabled"><i class="fa fa-chevron-left"></i></span>
                    <?php endif; ?>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1): ?>
                        <a href="?page=1">1</a>
                        <?php if ($startPage > 2): ?>
                            <span>…</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <span>…</span>
                        <?php endif; ?>
                        <a href="?page=<?= $totalPages ?>"><?= $totalPages ?></a>
                    <?php endif; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>">
                            <i class="fa fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="disabled"><i class="fa fa-chevron-right"></i></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <!-- Affichage si une seule page (pas de pagination) -->
            <div class="pagination-wrapper">
                <div class="info">
                    Affichage de <?= $totalTransactions ?> transaction(s) sur <?= $totalTransactions ?>
                </div>
                <div class="pagination-links">
                    <span class="disabled"><i class="fa fa-chevron-left"></i></span>
                    <span class="active">1</span>
                    <span class="disabled"><i class="fa fa-chevron-right"></i></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<script>
$(document).ready(function() {
    // Gestion des clics sur les lignes de groupe
    $(document).on('click', '.payment-group-row', function() {
        var groupId = $(this).data('group');
        var caret = $('.payment-group-caret[data-group="' + groupId + '"]');
        var detailRows = $('.fee-detail-row.' + groupId);
        
        var isOpen = caret.hasClass('open');
        
        if (isOpen) {
            detailRows.addClass('group-hidden');
            caret.removeClass('open');
        } else {
            detailRows.removeClass('group-hidden');
            caret.addClass('open');
        }
    });
    
    // Recherche
    var searchTimeout;
    $('#paymentSearch').on('keyup', function() {
        clearTimeout(searchTimeout);
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            window.location.href = window.location.pathname;
            return;
        }
        
        searchTimeout = setTimeout(function() {
            $('.payment-group-row').each(function() {
                var groupRow = $(this);
                var groupId = groupRow.data('group');
                var detailRows = $('.fee-detail-row.' + groupId);
                var groupMatch = (groupRow.data('search') || '').includes(query);
                
                var anyDetailMatch = false;
                detailRows.each(function() {
                    var match = ($(this).data('search') || '').includes(query);
                    if (match) anyDetailMatch = true;
                    $(this).toggleClass('group-hidden', !match);
                });
                
                var showGroup = groupMatch || anyDetailMatch;
                groupRow.toggle(showGroup);
                
                var caret = $('.payment-group-caret[data-group="' + groupId + '"]');
                if (anyDetailMatch && !groupMatch) {
                    detailRows.removeClass('group-hidden');
                    caret.addClass('open');
                }
            });
        }, 300);
    });
    
    $("[data-toggle=tooltip]").tooltip();
});
</script>

<?php include_once("footer.php"); ?>