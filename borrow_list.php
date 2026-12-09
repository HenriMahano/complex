<?php
session_start();
require_once("permission.php");
protectPage(['library']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$data   = new library();
$borrow = $data->getBorrowedBooks();

// Regrouper les emprunts par élève
$borrowGrouped = [];
foreach ($borrow as $b) {
    $key = $b['student_id'];
    if (!isset($borrowGrouped[$key])) {
        $borrowGrouped[$key] = [
            'student_id' => $b['student_id'],
            'matricule'  => $b['matricule'],
            'fname'      => $b['fname'],
            'lname'      => $b['lname'],
            'sname'      => $b['sname'],
            'class_option' => $b['class_option'],
            'total'      => 0,
            'returned'   => 0,
            'borrowed'   => 0,
            'items'      => []
        ];
    }
    $borrowGrouped[$key]['items'][] = $b;
    $borrowGrouped[$key]['total']++;
    if ($b['status'] == 'borrowed') {
        $borrowGrouped[$key]['borrowed']++;
    } else {
        $borrowGrouped[$key]['returned']++;
    }
}
// Convertir en tableau indexé
$borrowGrouped = array_values($borrowGrouped);
// Trier par nom
usort($borrowGrouped, function($a, $b) {
    return strcmp($a['fname'], $b['fname']);
});
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --red:#e03a3a; --gold:#e8a020;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px;
    flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s, transform .1s; text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-return { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; font-size:12px; padding:6px 12px; }
.btn-return:hover { background:#d0f5e6; }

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

.borrow-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.borrow-group-row:hover { background:#eef2fb; }
.borrow-group-row td:first-child { text-align:center; }

.borrow-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.borrow-group-caret.open { transform:rotate(90deg); }

.borrow-group-name { font-size:13.5px; color:var(--navy); }
.borrow-group-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.borrow-group-count { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }
.fee-detail-scope { color:var(--text); font-size:13px; padding-left:38px !important; }
.fee-detail-scope i { color:var(--accent); margin-right:7px; width:14px; text-align:center; }

.group-hidden { display: none !important; }

.days-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 10px; border-radius:20px;
    font-size:11px; font-weight:700;
}
.days-ok      { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }
.days-warn    { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; }
.days-late    { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; }

.status-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:3px 10px; border-radius:20px;
    font-size:10px; font-weight:700;
}
.status-borrowed { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; }
.status-returned { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }

.no-action { font-size:12px; color:var(--muted); font-style:italic; }

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }

.action-group { display:flex; gap:6px; justify-content:center; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-exchange" style="color:var(--accent);margin-right:10px;"></i>Livres empruntés</h1>
            <span>Suivi des emprunts en cours et retournés — <?= count($borrow) ?> emprunt(s) — <?= count($borrowGrouped) ?> élève(s)</span>
        </div>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Emprunts par élève</h2>
                <span style="font-size:13px;color:var(--muted);">
                    <?= count($borrowGrouped) ?> élève(s) · <?= count($borrow) ?> emprunt(s)
                </span>
            </div>
            <div style="padding:14px 24px;">
                <input type="text" id="borrowSearch" class="field-control" placeholder="Rechercher un élève, un livre ou une classe...">
            </div>
            <div class="table-responsive">
                <table class="fee-table" id="borrowTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Élève</th>
                            <th>Classe</th>
                            <th>Emprunts</th>
                            <th>Statut</th>
                            <th style="text-align:center;">Dernier emprunt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($borrowGrouped)): ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fa fa-inbox"></i>
                                    Aucun emprunt trouvé
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($borrowGrouped as $index => $group): 
                                $groupId = 'borrow-' . $index;
                                $searchData = htmlspecialchars(strtolower($group['fname'] . ' ' . $group['lname'] . ' ' . $group['matricule'] . ' ' . $group['class_option']));
                                $hasBorrowed = $group['borrowed'] > 0;
                            ?>
                                <!-- Ligne d'en-tête de l'élève -->
                                <tr class="borrow-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right borrow-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <strong class="borrow-group-name">
                                            <?= htmlspecialchars($group['fname'] . ' ' . $group['lname'] . ' ' . $group['sname']) ?>
                                        </strong>
                                        <div class="borrow-group-sub">
                                            <i class="fa fa-id-card" style="margin-right:3px;"></i>
                                            <?= htmlspecialchars($group['matricule']) ?>
                                        </div>
                                    </td>
                                    <td style="font-size:13px;color:var(--muted);">
                                        <?= htmlspecialchars($group['class_option']) ?>
                                    </td>
                                    <td class="borrow-group-count">
                                        <?= $group['total'] ?> emprunt(s)
                                        <?php if ($group['borrowed'] > 0): ?>
                                            <span style="font-size:11px;color:var(--red);">
                                                (<?= $group['borrowed'] ?> en cours)
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($hasBorrowed): ?>
                                            <span class="status-badge status-borrowed">
                                                <i class="fa fa-circle" style="font-size:6px;"></i>
                                                En cours
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-returned">
                                                <i class="fa fa-check"></i>
                                                Tout retourné
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;font-size:12px;color:var(--muted);white-space:nowrap;">
                                        <?php 
                                        $last = end($group['items']);
                                        echo date('d/m/Y', strtotime($last['borrow_date']));
                                        ?>
                                    </td>
                                </tr>

                                <!-- Lignes détail des emprunts -->
                                <?php foreach ($group['items'] as $borrowItem): 
                                    $detailSearch = $searchData . ' ' . strtolower($borrowItem['title']);
                                    $isBorrowed = $borrowItem['status'] == 'borrowed';
                                ?>
                                    <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="5" style="padding-left:38px !important;">
                                            <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">
                                                <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:60px;">
                                                    <i class="fa fa-book" style="color:var(--accent);margin-right:5px;"></i>
                                                    Livre
                                                </span>
                                                <span style="font-weight:500;font-size:13px;">
                                                    <?= htmlspecialchars($borrowItem['title']) ?>
                                                </span>
                                                <span style="font-size:12px;color:var(--muted);">
                                                    <i class="fa fa-calendar" style="margin-right:3px;"></i>
                                                    Emprunt : <?= date('d/m/Y', strtotime($borrowItem['borrow_date'])) ?>
                                                </span>
                                                <?php if ($isBorrowed): ?>
                                                    <?php
                                                    $start = new DateTime($borrowItem['borrow_date']);
                                                    $fin   = new DateTime();
                                                    $days  = $start->diff($fin)->days;
                                                    $cls   = $days > 5 ? 'days-late' : 'days-warn';
                                                    $ico   = $days > 5 ? 'fa-exclamation-triangle' : 'fa-clock-o';
                                                    ?>
                                                    <span class="days-badge <?= $cls ?>">
                                                        <i class="fa <?= $ico ?>"></i> <?= $days ?>j
                                                    </span>
                                                    <span class="status-badge status-borrowed">
                                                        <i class="fa fa-circle" style="font-size:6px;"></i>
                                                        En cours
                                                    </span>
                                                <?php else: ?>
                                                    <span style="font-size:12px;color:var(--muted);">
                                                        <i class="fa fa-undo" style="color:var(--green);margin-right:3px;"></i>
                                                        Retour : <?= date('d/m/Y', strtotime($borrowItem['return_date'])) ?>
                                                    </span>
                                                    <?php
                                                    $start = new DateTime($borrowItem['borrow_date']);
                                                    $fin   = new DateTime($borrowItem['return_date']);
                                                    $days  = $start->diff($fin)->days;
                                                    ?>
                                                    <span class="days-badge days-ok">
                                                        <i class="fa fa-check"></i> <?= $days ?>j
                                                    </span>
                                                    <span class="status-badge status-returned">
                                                        <i class="fa fa-check"></i> Retourné
                                                    </span>
                                                <?php endif; ?>
                                                <?php if ($isBorrowed): ?>
                                                    <button class="btn-pro btn-return" style="font-size:10px;padding:4px 10px;"
                                                            onclick="returnBook('<?= $borrowItem['id'] ?>','<?= $borrowItem['book_id'] ?>')">
                                                        <i class="fa fa-undo"></i> Retour
                                                    </button>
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

<script>
$(document).ready(function() {
    // Gestion des clics sur les lignes de groupe
    $('.borrow-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.borrow-group-caret[data-group="' + groupId + '"]');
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
    $('#borrowSearch').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            $('.borrow-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.borrow-group-caret').removeClass('open');
            return;
        }
        
        $('.borrow-group-row').each(function() {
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
            
            var caret = $('.borrow-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
});

function returnBook(id, book_id) {
    Swal.fire({
        title:'Confirmer le retour ?',
        text:"Ce livre sera marqué comme retourné.",
        icon:'question', showCancelButton:true,
        confirmButtonText:'Oui, retourner', cancelButtonText:'Annuler',
        confirmButtonColor:'#1baa72', cancelButtonColor:'#2f6de1'
    }).then(r => { if (r.isConfirmed) window.location.href = "borrowprocess.php?id="+id+"&book_id="+book_id+"&req=return"; });
}
</script>
<?php include_once("footer.php"); ?>