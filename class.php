<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','DE']);
require_once("config.php");
include_once("head.php");
include_once("nav.php");

$data    = new classes();
$all     = $data->fetchAll();
$dat     = new option();
$options = $dat->fetchAllActive();
$dater   = new schoolyear();
$schoolyear = $dater->fetchActive();

// Regrouper les classes par option
$classesGrouped = [];
foreach ($all as $class) {
    $key = $class['option_nom']; // Nom de l'option
    if (!isset($classesGrouped[$key])) {
        $classesGrouped[$key] = [
            'option_name' => $class['option_nom'],
            'option_id'   => $class['id'],
            'count'       => 0,
            'items'       => []
        ];
    }
    $classesGrouped[$key]['items'][] = $class;
    $classesGrouped[$key]['count']++;
}
// Convertir en tableau indexé et trier par ordre alphabétique
ksort($classesGrouped);
$classesGrouped = array_values($classesGrouped);
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s, transform .1s; text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-primary-pro { background:var(--accent); color:#fff; }
.btn-primary-pro:hover { opacity:.88; color:#fff; }
.btn-del { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 12px; }
.btn-del:hover { background:#ffe0e0; }
.btn-edit { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 12px; }
.btn-edit:hover { background:#dde8ff; }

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

.class-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.class-group-row:hover { background:#eef2fb; }
.class-group-row td:first-child { text-align:center; }

.class-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.class-group-caret.open { transform:rotate(90deg); }

.class-group-name { font-size:13.5px; color:var(--navy); }
.class-group-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.class-group-count { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }
.fee-detail-scope { color:var(--text); font-size:13px; padding-left:38px !important; }
.fee-detail-scope i { color:var(--accent); margin-right:7px; width:14px; text-align:center; }

.group-hidden { display: none !important; }

.badge-option {
    display:inline-block; background:#eef4ff; color:var(--accent);
    border:1px solid #c5d5f8; border-radius:20px;
    padding:2px 10px; font-size:11px; font-weight:700;
}
.badge-year {
    display:inline-block; background:#fff8ec; color:#9a6000;
    border:1px solid #f0c060; border-radius:20px;
    padding:2px 10px; font-size:11px; font-weight:700;
}
.badge-class {
    display:inline-block; background:var(--navy); color:#fff;
    border-radius:20px;
    padding:3px 12px; font-size:12px; font-weight:700;
}

.action-group { display:flex; gap:6px; justify-content:center; }

.modal-content { border:none; border-radius:14px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.18); }
.modal-header-pro {
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    padding:20px 26px; display:flex; align-items:center; justify-content:space-between;
}
.modal-header-pro h4 { color:#fff; font-size:16px; font-weight:700; margin:0; }
.modal-header-pro .close { color:rgba(255,255,255,.7); font-size:22px; background:none; border:none; cursor:pointer; }
.modal-header-pro .close:hover { color:#fff; }
.modal-body { padding:26px; }
.field-group { margin-bottom:16px; }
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
.btn-submit {
    width:100%; padding:12px; background:var(--green); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;
    transition:opacity .15s; margin-top:8px;
}
.btn-submit:hover { opacity:.88; }
.modal-footer-pro { padding:14px 26px; border-top:1px solid var(--border); background:var(--surface); text-align:center; }
.modal-footer-pro img { height:26px; width:auto; }

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-building" style="color:var(--accent);margin-right:10px;"></i>Classes</h1>
            <span>Gestion des classes par option — <?= count($all) ?> classe(s) — <?= count($classesGrouped) ?> option(s)</span>
        </div>
        <?php if (hasRoleBtn(['DE','Prefet'])): ?>
            <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#myModal">
                <i class="fa fa-plus"></i> Ajouter une classe
            </button>
        <?php endif; ?>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Classes par option</h2>
                <span style="font-size:13px;color:var(--muted);">
                    <?= count($classesGrouped) ?> option(s) · <?= count($all) ?> classe(s)
                </span>
            </div>
            <div style="padding:14px 24px;">
                <input type="text" id="classSearch" class="field-control" placeholder="Rechercher une option, une classe ou une année...">
            </div>
            <div class="table-responsive">
                <table class="fee-table" id="classTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Option</th>
                            <th>Nombre de classes</th>
                            <th>Années scolaires</th>
                            <?php if (hasRoleBtn(['DE','Prefet'])): ?>
                                <th style="text-align:center;">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($classesGrouped)): ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="fa fa-inbox"></i>
                                    Aucune classe trouvée
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($classesGrouped as $index => $group): 
                                $groupId = 'class-' . $index;
                                $searchData = htmlspecialchars(strtolower($group['option_name']));
                                $years = array_unique(array_column($group['items'], 'annee'));
                            ?>
                                <!-- Ligne d'en-tête de l'option -->
                                <tr class="class-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right class-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <strong class="class-group-name">
                                            <i class="fa fa-folder-open" style="color:var(--accent);margin-right:8px;"></i>
                                            <?= htmlspecialchars($group['option_name']) ?>
                                        </strong>
                                        <div class="class-group-sub">
                                            <?= $group['count'] ?> classe(s)
                                        </div>
                                    </td>
                                    <td class="class-group-count"><?= $group['count'] ?></td>
                                    <td>
                                        <?php foreach ($years as $year): ?>
                                            <span class="badge-year"><?= htmlspecialchars($year) ?></span>
                                        <?php endforeach; ?>
                                    </td>
                                    <?php if (hasRoleBtn(['DE','Prefet'])): ?>
                                        <td></td>
                                    <?php endif; ?>
                                </tr>

                                <!-- Lignes détail des classes -->
                                <?php foreach ($group['items'] as $class): 
                                    $detailSearch = $searchData . ' ' . strtolower($class['class'] . ' ' . $class['annee']);
                                    $doubl = !empty($class['doubl']) ? $class['doubl'] : '';
                                ?>
                                    <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="<?= hasRoleBtn(['DE','Prefet']) ? 4 : 3 ?>" style="padding-left:38px !important;">
                                            <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">
                                                <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:60px;">
                                                    <i class="fa fa-graduation-cap" style="color:var(--accent);margin-right:5px;"></i>
                                                    Classe
                                                </span>
                                                <span class="badge-class">
                                                    <?= htmlspecialchars($class['class']) ?>
                                                    <?php if ($doubl): ?>
                                                        <span style="font-weight:400;opacity:.8;"><?= htmlspecialchars($doubl) ?></span>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="badge-year">
                                                    <i class="fa fa-calendar" style="margin-right:4px;"></i>
                                                    <?= htmlspecialchars($class['annee']) ?>
                                                </span>
                                                <span style="font-size:12px;color:var(--muted);">
                                                    <i class="fa fa-tag" style="color:var(--accent);margin-right:4px;"></i>
                                                    <?= htmlspecialchars($class['option_nom']) ?>
                                                </span>
                                                <?php if (hasRoleBtn(['DE','Prefet']) && hasRoleBtn(['DE'])): ?>
                                                    <div class="action-group" style="margin-left:auto;">
                                                        <button class="btn-pro btn-del"
                                                            onclick="confirmerSuppression(<?= $class['id'] ?>, '<?= addslashes($class['class'] . ' ' . $class['option_nom']) ?>')">
                                                            <i class="fa fa-trash"></i> Supprimer
                                                        </button>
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

<!-- Modal Ajouter Classe -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-plus" style="margin-right:8px;"></i>Ajouter une classe</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="classprocess.php" method="POST">
                    <div class="field-group">
                        <label class="field-label">Classe *</label>
                        <select name="class" class="field-control" required>
                            <option value="">— Sélectionner —</option>
                            <option value="7ème">7ème</option>
                            <option value="8ème">8ème</option>
                            <option value="1ère">1ère</option>
                            <option value="2ème">2ème</option>
                            <option value="3ème">3ème</option>
                            <option value="4ème">4ème</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Dédoublée</label>
                        <select name="doubl" class="field-control">
                            <option value="">Pas de double</option>
                            <?php foreach (['A','B','C','D','E','F','G','H','I','J','K'] as $l): ?>
                                <option value="/<?= $l ?>"><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Option *</label>
                        <select name="option_id" class="field-control" required>
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($options as $opt): ?>
                                <option value="<?= $opt['id'] ?>"><?= htmlspecialchars($opt['options']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php foreach ($schoolyear as $yeard): ?>
                        <input type="hidden" name="year_id" value="<?= $yeard['id'] ?>">
                    <?php endforeach; ?>
                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fa fa-check"></i> Ajouter la classe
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
$(document).ready(function() {
    // Gestion des clics sur les lignes de groupe
    $('.class-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.class-group-caret[data-group="' + groupId + '"]');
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
    $('#classSearch').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            $('.class-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.class-group-caret').removeClass('open');
            return;
        }
        
        $('.class-group-row').each(function() {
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
            
            var caret = $('.class-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
    
    $("[data-toggle=tooltip]").tooltip();
});

function confirmerSuppression(id, className) {
    Swal.fire({
        title:'Supprimer cette classe ?',
        html:'La classe <strong>' + className + '</strong> sera supprimée définitivement.',
        icon:'warning', showCancelButton:true,
        confirmButtonText:'Oui, supprimer', cancelButtonText:'Annuler',
        confirmButtonColor:'#e03a3a', cancelButtonColor:'#2f6de1'
    }).then(r => { if (r.isConfirmed) window.location.href = 'classprocess.php?id=' + id + '&class=' + encodeURIComponent(className) + '&req=delete'; });
}
</script>

<?php include_once("footer.php"); ?>