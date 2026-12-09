<?php 
session_start();
require_once("permission.php");
protectPage(['Comptable', 'Prefet','Admin']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$data = new expense();
$all  = $data->getExpenses();

// Regrouper les dépenses par motif
$expensesGrouped = [];
foreach ($all as $expense) {
    $key = $expense['expense_motif'];
    if (!isset($expensesGrouped[$key])) {
        $expensesGrouped[$key] = [
            'motif'      => $expense['expense_motif'],
            'total'      => 0,
            'count'      => 0,
            'pending'    => 0,
            'approved'   => 0,
            'rejected'   => 0,
            'items'      => []
        ];
    }
    $expensesGrouped[$key]['items'][] = $expense;
    $expensesGrouped[$key]['total'] += (float) $expense['eamount'];
    $expensesGrouped[$key]['count']++;
    
    if ($expense['approval'] == 'Pending') {
        $expensesGrouped[$key]['pending']++;
    } elseif ($expense['approval'] == 'Approved') {
        $expensesGrouped[$key]['approved']++;
    } else {
        $expensesGrouped[$key]['rejected']++;
    }
}
// Convertir en tableau indexé
$expensesGrouped = array_values($expensesGrouped);
?>

<style>
:root {
    --navy:   #1a2744;
    --accent: #2f6de1;
    --green:  #1baa72;
    --gold:   #e8a020;
    --red:    #e03a3a;
    --surface:#f5f7fb;
    --card:   #ffffff;
    --border: #dde3ef;
    --text:   #1c2333;
    --muted:  #6b7694;
    --radius: 10px;
}

.midde_cont { background: var(--surface); min-height: 100vh; }

/* ── Page header ── */
.page-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 24px 32px 18px;
    background: var(--card);
    border-bottom: 1px solid var(--border);
    margin-bottom: 28px;
    flex-wrap: wrap; gap: 12px;
}
.page-header-left h1 { font-size: 20px; font-weight: 700; color: var(--navy); margin: 0 0 2px; }
.page-header-left span { font-size: 13px; color: var(--muted); }

/* ── Boutons ── */
.btn-pro {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 18px; border-radius: 7px;
    font-size: 13px; font-weight: 600;
    border: none; cursor: pointer;
    transition: opacity .15s, transform .1s;
    text-decoration: none;
}
.btn-pro:active { transform: scale(.97); }
.btn-primary-pro { background: var(--accent); color: #fff; }
.btn-primary-pro:hover { opacity: .88; color: #fff; }
.btn-approve { background: #e6f9f0; color: #0e7044; border: 1px solid #9adec0; font-size: 12px; padding: 6px 12px; }
.btn-approve:hover { background: #d0f5e6; }
.btn-reject  { background: #fff0f0; color: var(--red); border: 1px solid #f5b8b8; font-size: 12px; padding: 6px 12px; }
.btn-reject:hover  { background: #ffe0e0; }

/* ── Card ── */
.card-pro {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 6px rgba(26,39,68,.06);
}
.card-head {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
}
.card-head h2 {
    font-size: 12px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .6px;
    color: var(--navy); margin: 0;
}

.field-control {
    width:100%; padding:10px 13px;
    border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text);
    background:#fff; outline:none;
    transition:border-color .15s, box-shadow .15s;
    box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.15); }

/* ── Table groupée ── */
.fee-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.fee-table thead tr { background: var(--navy); }
.fee-table thead th {
    padding: 12px 14px; color: #fff;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px;
    text-align: left; white-space: nowrap;
}

.expense-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.expense-group-row:hover { background:#eef2fb; }
.expense-group-row td:first-child { text-align:center; }

.expense-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.expense-group-caret.open { transform:rotate(90deg); }

.expense-group-name { font-size:13.5px; color:var(--navy); }
.expense-group-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.expense-group-amount { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }
.fee-detail-scope { color:var(--text); font-size:13px; padding-left:38px !important; }
.fee-detail-scope i { color:var(--accent); margin-right:7px; width:14px; text-align:center; }

.group-hidden { display: none !important; }

/* Badges statut */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 11px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .3px;
    white-space: nowrap;
}
.badge-pending  { background: #fff8ec; color: #9a6000; border: 1px solid #f0c060; }
.badge-approved { background: #e6f9f0; color: #0e7044; border: 1px solid #9adec0; }
.badge-rejected { background: #fff0f0; color: var(--red); border: 1px solid #f5b8b8; }

.status-pill {
    display:inline-block; font-size:11px; font-weight:700;
    padding:3px 10px; border-radius:20px;
}
.status-pill.status-pending  { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; }
.status-pill.status-approved { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }
.status-pill.status-rejected { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; }

.amount-cell { font-weight: 700; font-family: 'Courier New', monospace; color: var(--navy); }
.no-action { font-size: 11px; color: var(--muted); font-style: italic; }
.action-group { display: flex; gap: 6px; align-items: center; justify-content: center; }

/* ── Modal ── */
.modal-content { border: none; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.18); }
.modal-header-pro {
    background: linear-gradient(135deg, var(--navy) 0%, #2d4a9e 100%);
    padding: 20px 26px;
    display: flex; align-items: center; justify-content: space-between;
}
.modal-header-pro h4 { color: #fff; font-size: 16px; font-weight: 700; margin: 0; }
.modal-header-pro .close { color: rgba(255,255,255,.7); font-size: 22px; background: none; border: none; cursor: pointer; line-height: 1; }
.modal-header-pro .close:hover { color: #fff; }
.modal-body { padding: 28px 26px; }

.field-group { margin-bottom: 18px; }
.field-label {
    font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .5px;
    color: var(--muted); display: block; margin-bottom: 6px;
}
.field-control {
    width: 100%; padding: 10px 13px;
    border: 1.5px solid var(--border);
    border-radius: 7px; font-size: 14px; color: var(--text);
    background: #fff; outline: none;
    transition: border-color .15s, box-shadow .15s;
    box-sizing: border-box;
}
.field-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(47,109,225,.15); }
select.field-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 34px;
}
textarea.field-control { resize: vertical; min-height: 80px; }

.btn-submit {
    width: 100%; padding: 12px;
    background: var(--green); color: #fff;
    border: none; border-radius: 8px;
    font-size: 14px; font-weight: 700;
    cursor: pointer; display: flex;
    align-items: center; justify-content: center; gap: 8px;
    transition: opacity .15s;
    margin-top: 8px;
}
.btn-submit:hover { opacity: .88; }

.modal-footer-pro {
    padding: 14px 26px; border-top: 1px solid var(--border);
    background: var(--surface); text-align: center;
}
.modal-footer-pro img { height: 26px; width: auto; }

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }

/* Badge de statut dans l'en-tête du groupe */
.group-status-badge {
    display:inline-flex; align-items:center; gap:4px;
    font-size:10px; font-weight:600;
    padding:2px 10px; border-radius:20px;
    margin-left:6px;
    vertical-align:middle;
}
.group-status-badge.pending { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; }
.group-status-badge.approved { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }
.group-status-badge.rejected { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; }
</style>

<div class="midde_cont">
    <div class="container-fluid px-0">

        <!-- Page header -->
        <div class="page-header">
            <div class="page-header-left">
                <h1><i class="fa fa-credit-card" style="color:var(--accent);margin-right:10px;"></i>Dépenses</h1>
                <span>Suivi et approbation des dépenses — <?= count($all) ?> entrée(s) — <?= count($expensesGrouped) ?> motif(s)</span>
            </div>
            <?php if (hasRoleBtn(['Comptable'])): ?>
                <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#myModal">
                    <i class="fa fa-plus"></i> Nouvelle dépense
                </button>
            <?php endif; ?>
        </div>

        <div class="px-3 px-md-4">            
            <div class="card-pro">
                <div class="card-head">
                    <h2>Dépenses par motif</h2>
                    <span style="font-size:13px;color:var(--muted);">
                        <?= count($expensesGrouped) ?> motif(s) · 
                        <?php 
                        $totalAmount = 0;
                        foreach ($expensesGrouped as $g) {
                            $totalAmount += $g['total'];
                        }
                        echo '$' . number_format($totalAmount, 2) . ' total';
                        ?>
                    </span>
                </div>
                <div style="padding:14px 24px;">
                    <input type="text" id="expenseSearch" class="field-control" placeholder="Rechercher un motif, une description ou un créateur...">
                </div>
                <div class="table-responsive">
                    <table class="fee-table" id="expenseTable">
                        <thead>
                            <tr>
                                <th style="width:30px;"></th>
                                <th>Motif</th>
                                <th>Total</th>
                                <th>Nombre</th>
                                <th>Statut</th>
                                <th style="text-align:center;">Dernière activité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($expensesGrouped)): ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fa fa-inbox"></i>
                                        Aucune dépense trouvée
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($expensesGrouped as $index => $group): 
                                    $groupId = 'exp-' . $index;
                                    $searchData = htmlspecialchars(strtolower($group['motif']));
                                    $lastExpense = $group['items'][0]; // Déjà trié par date desc
                                    $totalAmount = $group['total'];
                                    $totalCount = $group['count'];
                                    $pendingCount = $group['pending'];
                                    $approvedCount = $group['approved'];
                                    $rejectedCount = $group['rejected'];
                                    
                                    // Déterminer le statut global du groupe
                                    if ($pendingCount > 0 && $approvedCount == 0 && $rejectedCount == 0) {
                                        $groupStatus = 'pending';
                                        $statusLabel = 'Toutes en attente';
                                    } elseif ($pendingCount == 0 && $approvedCount > 0 && $rejectedCount == 0) {
                                        $groupStatus = 'approved';
                                        $statusLabel = 'Toutes approuvées';
                                    } elseif ($pendingCount == 0 && $approvedCount == 0 && $rejectedCount > 0) {
                                        $groupStatus = 'rejected';
                                        $statusLabel = 'Toutes rejetées';
                                    } else {
                                        $groupStatus = 'mixed';
                                        $statusLabel = 'Mixte';
                                    }
                                ?>
                                    <!-- Ligne d'en-tête du motif -->
                                    <tr class="expense-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                        <td>
                                            <i class="fa fa-chevron-right expense-group-caret" data-group="<?= $groupId ?>"></i>
                                        </td>
                                        <td>
                                            <strong class="expense-group-name">
                                                <?= htmlspecialchars($group['motif']) ?>
                                            </strong>
                                            <div class="expense-group-sub">
                                                <?= $totalCount ?> dépense(s) · 
                                                <?php if ($pendingCount > 0): ?>
                                                    <span style="color:#9a6000;"><?= $pendingCount ?> en attente</span>
                                                <?php endif; ?>
                                                <?php if ($approvedCount > 0): ?>
                                                    <?= ($pendingCount > 0) ? ' · ' : '' ?>
                                                    <span style="color:#0e7044;"><?= $approvedCount ?> approuvée(s)</span>
                                                <?php endif; ?>
                                                <?php if ($rejectedCount > 0): ?>
                                                    <?= ($pendingCount > 0 || $approvedCount > 0) ? ' · ' : '' ?>
                                                    <span style="color:var(--red);"><?= $rejectedCount ?> rejetée(s)</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="expense-group-amount">$<?= number_format($totalAmount, 2) ?></td>
                                        <td><?= $totalCount ?></td>
                                        <td>
                                            <?php if ($groupStatus == 'pending'): ?>
                                                <span class="status-pill status-pending">
                                                    <i class="fa fa-clock"></i> En attente
                                                </span>
                                            <?php elseif ($groupStatus == 'approved'): ?>
                                                <span class="status-pill status-approved">
                                                    <i class="fa fa-check"></i> Approuvé
                                                </span>
                                            <?php elseif ($groupStatus == 'rejected'): ?>
                                                <span class="status-pill status-rejected">
                                                    <i class="fa fa-times"></i> Rejeté
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill" style="background:#eef4ff;color:var(--accent);border:1px solid #c5d5f8;">
                                                    <i class="fa fa-random"></i> Mixte
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center;font-size:12px;color:var(--muted);white-space:nowrap;">
                                            <?= date('d/m/Y H:i', strtotime($lastExpense['edate'])) ?>
                                        </td>
                                    </tr>

                                    <!-- Lignes détail des dépenses -->
                                    <?php foreach ($group['items'] as $expense): 
                                        $detailSearch = $searchData . ' ' . strtolower($expense['description'] . ' ' . $expense['created_by']);
                                    ?>
                                        <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                            <td></td>
                                            <td colspan="5" style="padding-left:38px !important;">
                                                <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">
                                                    <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:60px;">
                                                        <i class="fa fa-file-text-o" style="color:var(--accent);margin-right:5px;"></i>
                                                        Détail>>
                                                    </span>
                                                    <span style="font-size:13px;color:var(--muted);">
                                                        <i class="fa fa-user" style="margin-right:3px;color:var(--accent);"></i>
                                                        <?= htmlspecialchars($expense['created_by']) ?>
                                                    </span>
                                                    <span style="font-size:12px;color:var(--muted);">
                                                        <i class="fa fa-tag" style="margin-right:3px;color:var(--gold);"></i>
                                                        <?= htmlspecialchars($expense['fee_desc']) ?>
                                                    </span>
                                                    <span style="font-size:12px;color:var(--muted);">
                                                        <i class="fa fa-calendar" style="margin-right:3px;"></i>
                                                        <?= date('d/m/Y H:i', strtotime($expense['edate'])) ?>
                                                    </span>
                                                    <span class="amount-cell" style="font-size:14px;">
                                                        $<?= number_format($expense['eamount'], 2) ?>
                                                    </span>
                                                    <?php if (!empty($expense['description'])): ?>
                                                        <span style="font-size:12px;color:var(--muted);font-style:italic;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                            "<?= htmlspecialchars($expense['description']) ?>"
                                                        </span>
                                                    <?php endif; ?>
                                                    <span>
                                                        <?php if ($expense['approval'] == 'Pending'): ?>
                                                            <span class="status-badge badge-pending" style="font-size:10px;padding:2px 8px;">
                                                                <i class="fa fa-clock"></i> En attente
                                                            </span>
                                                        <?php elseif ($expense['approval'] == 'Approved'): ?>
                                                            <span class="status-badge badge-approved" style="font-size:10px;padding:2px 8px;">
                                                                <i class="fa fa-check"></i> Approuvée
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="status-badge badge-rejected" style="font-size:10px;padding:2px 8px;">
                                                                <i class="fa fa-times"></i> Rejetée
                                                            </span>
                                                        <?php endif; ?>
                                                    </span>
                                                    <?php if (hasRoleBtn(['Prefet']) && $expense['approval'] == 'Pending'): ?>
                                                        <div class="action-group" style="gap:4px;">
                                                            <a class="btn-pro btn-approve" style="font-size:10px;padding:4px 10px;"
                                                               href="expensesprocess?id=<?= $expense['id'] ?>&req=approve"
                                                               onclick="return confirmer(event, this, 'Approuver ?', 'Voulez-vous approuver cette dépense ?', 'question')">
                                                                <i class="fa fa-check"></i> Approuver
                                                            </a>
                                                            <a class="btn-pro btn-reject" style="font-size:10px;padding:4px 10px;"
                                                               href="expensesprocess?id=<?= $expense['id'] ?>&req=reject"
                                                               onclick="return confirmer(event, this, 'Rejeter ?', 'Voulez-vous rejeter cette dépense ?', 'question')">
                                                                <i class="fa fa-times"></i> Rejeter
                                                            </a>
                                                        </div>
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
            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL DÉPENSE ══ -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-pro">
                <h4><i class="fa fa-plus" style="margin-right:8px;"></i>Nouvelle dépense</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form action="expensesprocess.php" method="POST">

                    <div class="field-group">
                        <label class="field-label">Motif de dépense</label>
                        <select name="motif_id" class="field-control" required>
                            <option value="">— Sélectionner —</option>
                            <?php
                            $motif  = new expensemotif();
                            $motifs = $motif->getExpenseActiveMotifs();
                            foreach ($motifs as $m):
                            ?>
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['motif']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Depuis quels frais</label>
                        <select name="fees_id" class="field-control" required>
                            <option value="">— Sélectionner —</option>
                            <?php
                            $schoolfees = new motifs();
                            $fees = $schoolfees->fetchAllActive();
                            foreach ($fees as $fee):
                            ?>
                                <option value="<?= $fee['id'] ?>"><?= htmlspecialchars($fee['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Description</label>
                        <textarea name="description" class="field-control" placeholder="Détails de la dépense…"></textarea>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Montant ($)</label>
                        <input type="number" name="eamount" class="field-control"
                               placeholder="0.00" step="0.01" required>
                    </div>

                    <input type="hidden" name="created_by" value="<?= $_SESSION['id'] ?>">

                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fa fa-check"></i> Enregistrer la dépense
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
function confirmer(e, element, title, message, icon) {
    e.preventDefault();
    Swal.fire({
        title: title,
        text: message,
        icon: icon,
        showCancelButton: true,
        confirmButtonText: 'Oui',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#2f6de1'
    }).then(r => { if (r.isConfirmed) window.location.href = element.href; });
    return false;
}

$(document).ready(function() {
    // Gestion des clics sur les lignes de groupe
    $('.expense-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.expense-group-caret[data-group="' + groupId + '"]');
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
    $('#expenseSearch').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            $('.expense-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.expense-group-caret').removeClass('open');
            return;
        }
        
        $('.expense-group-row').each(function() {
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
            
            var caret = $('.expense-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
    
    // DataTable remplacé par une recherche personnalisée
    // On garde juste le tooltip
    $("[data-toggle=tooltip]").tooltip();
});
</script>

<?php include_once("footer.php"); ?>