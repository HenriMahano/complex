<?php
session_start();
require_once("permission.php");
protectPage(['Prefet']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");
include_once("nav.php");

$motifObj  = new motifs();
$motifs    = $motifObj->fetchAllActive();
$optionObj = new option();
$options   = $optionObj->fetchAllActive();
$classObj  = new classes();
$classes   = $classObj->fetchAllClasses();
$feesObj   = new schoolfees();
$fees      = $feesObj->fetchAllFees();

// Regroupement des frais par motif
$feesGrouped = [];
foreach ($fees as $f) {
    $key = $f['motif_name'];
    if (!isset($feesGrouped[$key])) {
        $feesGrouped[$key] = [
            'motif_name'  => $f['motif_name'],
            'motif_id'    => $f['id'],
            'school_year' => $f['school_year'],
            'amounts'     => [],
            'items'       => [],
        ];
    }
    $feesGrouped[$key]['amounts'][] = (float) $f['amount'];
    $feesGrouped[$key]['items'][]   = $f;
}
// Convertir en tableau indexé pour avoir des indices numériques
$feesGrouped = array_values($feesGrouped);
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
.btn-activate   { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; font-size:12px; padding:6px 12px; }
.btn-activate:hover { background:#fff0d0; }
.btn-deactivate { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; font-size:12px; padding:6px 12px; }
.btn-deactivate:hover { background:#d0f5e6; }
.btn-edit  { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 10px; }
.btn-edit:hover { background:#dde8ff; }
.btn-del   { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 10px; }
.btn-del:hover { background:#ffe0e0; }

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

.field-label-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:5px; flex-wrap:wrap; gap:6px; }
.field-control:disabled { background:#f1f3f8; color:var(--muted); cursor:not-allowed; opacity:.7; }

.scope-tabs { display:flex; gap:6px; margin-bottom:10px; }
.scope-tab {
    flex:1; display:flex; align-items:center; justify-content:center; gap:7px;
    padding:9px 10px; border-radius:7px; border:1.5px solid var(--border);
    background:#fff; color:var(--muted); font-size:12.5px; font-weight:700;
    cursor:pointer; transition:background .15s, border-color .15s, color .15s;
}
.scope-tab:hover { border-color:#c5d5f8; color:var(--accent); }
.scope-tab.active { background:var(--accent); border-color:var(--accent); color:#fff; }

.scope-panel {
    border:1.5px solid var(--border); border-radius:8px; overflow:hidden;
    background:#fbfcfe;
}
.scope-panel-head {
    display:flex; align-items:center; justify-content:space-between;
    padding:8px 12px; background:#f1f4fa; border-bottom:1px solid var(--border);
    font-size:11.5px; color:var(--muted); font-weight:600;
}
.scope-select-all {
    border:none; background:none; color:var(--accent); font-size:11.5px;
    font-weight:700; cursor:pointer; padding:2px 4px;
}
.scope-select-all:hover { text-decoration:underline; }

.check-grid {
    max-height:190px; overflow-y:auto;
    display:grid; grid-template-columns:1fr 1fr; gap:1px;
    background:var(--border);
}
.check-item {
    display:flex; align-items:center; gap:8px;
    background:#fff; padding:8px 12px; margin:0;
    font-size:13px; color:var(--text); cursor:pointer;
    transition:background .12s;
}
.check-item:hover { background:#eef4ff; }
.check-item input { accent-color:var(--accent); cursor:pointer; flex-shrink:0; }
.check-empty { grid-column:1/-1; padding:18px; text-align:center; color:var(--muted); font-size:12.5px; background:#fff; }

.scope-hint {
    font-size:11.5px; color:var(--muted); margin-top:7px;
    display:flex; align-items:center; gap:6px;
}
.scope-hint i { color:var(--accent); }

.amount-cell { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }
.action-group { display:flex; gap:6px; justify-content:center; }

.fee-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.fee-table thead tr { background:var(--navy); }
.fee-table thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; }
.fee-table tbody td { padding:12px 14px; color:var(--text); vertical-align:middle; }

.fee-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.fee-group-row:hover { background:#eef2fb; }
.fee-group-row td:first-child { text-align:center; }

.fee-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.fee-group-caret.open { transform:rotate(90deg); }

.fee-group-name { font-size:13.5px; color:var(--navy); }
.fee-group-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.fee-group-amount { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }

.status-pill {
    display:inline-block; font-size:11px; font-weight:700;
    padding:3px 10px; border-radius:20px;
}
.status-pill.status-all     { background:#e6f9f0; color:#0e7044; }
.status-pill.status-none    { background:#fff0f0; color:var(--red); }
.status-pill.status-partial { background:#fff8ec; color:#9a6000; }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }
.fee-detail-scope { color:var(--text); font-size:13px; padding-left:38px !important; }
.fee-detail-scope i { color:var(--accent); margin-right:7px; width:14px; text-align:center; }

.group-hidden { display: none !important; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-tag" style="color:var(--accent);margin-right:10px;"></i>Frais scolaires</h1>
            <span>Configuration des frais par classe ou option</span>
        </div>
        <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#myModal">
            <i class="fa fa-plus"></i> Ajouter des frais
        </button>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro" style="margin-bottom:18px;">
            <div class="card-head">
                <h2>Liste des frais</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($feesGrouped) ?> motif(s) — <?= count($fees) ?> entrée(s)</span>
            </div>
            <div style="padding:14px 24px;">
                <input type="text" id="feeSearch" class="field-control" placeholder="Rechercher un motif, une option ou une classe...">
            </div>
            <div class="table-responsive">
                <table class="fee-table" id="feeTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Motif</th>
                            <th>Application</th>
                            <th>Montant</th>
                            <th style="text-align:center;">Statut</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($feesGrouped)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:50px;color:var(--muted);">
                                    <i class="fa fa-inbox" style="font-size:34px;display:block;margin-bottom:10px;"></i>
                                    Aucun frais configuré pour le moment
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($feesGrouped as $index => $group): 
                                $amounts    = array_unique($group['amounts']);
                                $sameAmount = count($amounts) === 1;
                                $minAmt     = min($group['amounts']);
                                $maxAmt     = max($group['amounts']);
                                $activeCount = count(array_filter($group['items'], function($i) { return $i['year_active'] == 1; }));
                                $totalCount  = count($group['items']);
                                $groupId     = 'group-' . $index;
                                $searchData  = htmlspecialchars(strtolower($group['motif_name']));
                            ?>
                                <!-- Ligne d'en-tête du motif -->
                                <tr class="fee-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right fee-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <strong class="fee-group-name"><?= htmlspecialchars($group['motif_name']) ?></strong>
                                        <div class="fee-group-sub"><?= htmlspecialchars($group['school_year']) ?> · <?= $totalCount ?> application(s)</div>
                                    </td>
                                    <td colspan="2" class="fee-group-amount">
                                        <?= $sameAmount ? '$' . number_format($minAmt, 4) : '$' . number_format($minAmt, 4) . ' – $' . number_format($maxAmt, 4) ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <span class="status-pill <?= $activeCount === $totalCount ? 'status-all' : ($activeCount === 0 ? 'status-none' : 'status-partial') ?>">
                                            <?= $activeCount ?>/<?= $totalCount ?> actif(s)
                                        </span>
                                    </td>
                                    <td></td>
                                </tr>

                                <!-- Lignes détail -->
                                <?php foreach ($group['items'] as $f):
                                    $scopeLabel = '';
                                    $scopeIcon = '';
                                    if (!empty($f['option_name']) && $f['option_name'] !== 'Toutes les options') {
                                        $scopeLabel = $f['option_name']; 
                                        $scopeIcon = 'fa-folder-o';
                                    } elseif (!empty($f['class_name']) && $f['class_name'] !== 'Toutes les classes') {
                                        $scopeLabel = $f['class_name']; 
                                        $scopeIcon = 'fa-graduation-cap';
                                    } else {
                                        $scopeLabel = 'Toutes options & classes'; 
                                        $scopeIcon = 'fa-globe';
                                    }
                                    $detailSearch = $searchData . ' ' . strtolower($scopeLabel);
                                ?>
                                    <tr class="fee-detail-row group-<?= $index ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="2" class="fee-detail-scope">
                                            <i class="fa <?= $scopeIcon ?>"></i> <?= htmlspecialchars($scopeLabel) ?>
                                        </td>
                                        <td class="amount-cell">$<?= number_format($f['amount'], 4) ?></td>
                                        <td style="text-align:center;">
                                            <?php if ($f['year_active'] == 0): ?>
                                                <a class="btn-pro btn-activate"
                                                   href="feesprocess?id=<?= $f['id'] ?>&req=activate"
                                                   onclick="return confirmAction(event, this, 'Activer ces frais ?', 'Ces frais seront activés.')">
                                                    <i class="fa fa-times"></i> Inactif
                                                </a>
                                            <?php else: ?>
                                                <a class="btn-pro btn-deactivate"
                                                   href="feesprocess?id=<?= $f['id'] ?>&req=desactivate"
                                                   onclick="return confirmAction(event, this, 'Désactiver ces frais ?', 'Ces frais seront désactivés.')">
                                                    <i class="fa fa-check"></i> Actif
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <a class="btn-pro btn-edit" href="editfees?id=<?= $f['id'] ?>">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <button class="btn-pro btn-del" onclick="confirmDelete(<?= $f['id'] ?>, '<?= addslashes($group['motif_name']) ?>')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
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

<!-- Modal Ajouter Frais -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-plus" style="margin-right:8px;"></i>Ajouter des frais</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="feesprocess.php" method="POST" id="addFeesForm">
                    <div class="field-group">
                        <label class="field-label">Motif de paiement *</label>
                        <select name="motif_id" class="field-control" required>
                            <option value="">— Choisir un motif —</option>
                            <?php foreach ($motifs as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">S'applique à *</label>
                        <div class="scope-tabs">
                            <button type="button" class="scope-tab active" data-mode="options">
                                <i class="fa fa-folder-o"></i> Options
                            </button>
                            <button type="button" class="scope-tab" data-mode="classes">
                                <i class="fa fa-graduation-cap"></i> Classes
                            </button>
                        </div>

                        <div class="scope-panel" data-mode="options">
                            <div class="scope-panel-head">
                                <span><?= count($options) ?> option(s) disponible(s)</span>
                                <button type="button" class="scope-select-all">Tout cocher</button>
                            </div>
                            <div class="check-grid">
                                <?php foreach ($options as $o): ?>
                                    <label class="check-item">
                                        <input type="checkbox" name="option_id[]" value="<?= $o['id'] ?>">
                                        <span><?= htmlspecialchars($o['options']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                                <?php if (empty($options)): ?>
                                    <div class="check-empty">Aucune option active</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="scope-panel" data-mode="classes" style="display:none;">
                            <div class="scope-panel-head">
                                <span><?= count($classes) ?> classe(s) disponible(s)</span>
                                <button type="button" class="scope-select-all">Tout cocher</button>
                            </div>
                            <div class="check-grid">
                                <?php foreach ($classes as $c): ?>
                                    <label class="check-item">
                                        <input type="checkbox" name="class_id[]" value="<?= $c['id'] ?>">
                                        <span><?= htmlspecialchars($c['class'].' '.$c['option_nom']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                                <?php if (empty($classes)): ?>
                                    <div class="check-empty">Aucune classe disponible</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="scope-hint"><i class="fa fa-info-circle"></i> Coche une ou plusieurs cases — un frais sera créé pour chaque sélection.</div>
                    </div>
                    <input type="hidden" name="scope_mode" id="scopeMode" value="options">
                    <div class="field-group">
                        <label class="field-label">Montant (USD) *</label>
                        <input type="number" name="amount" step="0.01" min="0.1" class="field-control" placeholder="0.00" required>
                    </div>
                    <button type="submit" name="add_fees" class="btn-submit">
                        <i class="fa fa-check"></i> Ajouter les frais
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
    // Gestion des onglets scope
    $('.scope-tab').on('click', function() {
        var mode = $(this).data('mode');
        
        // Mettre à jour les onglets
        $('.scope-tab').removeClass('active');
        $(this).addClass('active');
        
        // Mettre à jour le mode
        $('#scopeMode').val(mode);
        
        // Afficher/masquer les panneaux
        $('.scope-panel').hide();
        $('.scope-panel[data-mode="' + mode + '"]').show();
        
        // Décocher les cases du panneau masqué
        var inactiveMode = (mode === 'options') ? 'class_id[]' : 'option_id[]';
        $('input[name="' + inactiveMode + '"]').prop('checked', false);
    });
    
    // Gestion du "Tout cocher"
    $('.scope-select-all').on('click', function() {
        var panel = $(this).closest('.scope-panel');
        var checkboxes = panel.find('input[type="checkbox"]');
        var allChecked = checkboxes.filter(':checked').length === checkboxes.length;
        checkboxes.prop('checked', !allChecked);
        $(this).text(allChecked ? 'Tout cocher' : 'Tout décocher');
    });
    
    // Gestion des clics sur les lignes de groupe
    $('.fee-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.fee-group-caret[data-group="' + groupId + '"]');
        var detailRows = $('.fee-detail-row.' + groupId);
        
        // Vérifier si le groupe est ouvert
        var isOpen = caret.hasClass('open');
        
        // Basculer l'affichage
        if (isOpen) {
            detailRows.addClass('group-hidden');
            caret.removeClass('open');
        } else {
            detailRows.removeClass('group-hidden');
            caret.addClass('open');
        }
    });
    
    // Recherche
    $('#feeSearch').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            // Réinitialiser
            $('.fee-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.fee-group-caret').removeClass('open');
            return;
        }
        
        $('.fee-group-row').each(function() {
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
            
            // Afficher ou masquer le groupe
            var showGroup = groupMatch || anyDetailMatch;
            groupRow.toggle(showGroup);
            
            // Ouvrir automatiquement si des détails correspondent
            var caret = $('.fee-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
    
    // Validation du formulaire
    $('#addFeesForm').on('submit', function(e) {
        var mode = $('#scopeMode').val();
        var name = (mode === 'options') ? 'option_id[]' : 'class_id[]';
        var checked = $('input[name="' + name + '"]:checked').length;
        
        if (checked === 0) {
            e.preventDefault();
            Swal.fire({
                title: 'Sélection requise',
                text: 'Coche au moins une ' + (mode === 'options' ? 'option' : 'classe') + '.',
                icon: 'warning',
                confirmButtonColor: '#2f6de1'
            });
        }
    });
});

// Fonctions de confirmation
function confirmAction(e, element, title, message) {
    e.preventDefault();
    Swal.fire({
        title: title,
        text: message,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#2f6de1'
    }).then(function(result) {
        if (result.isConfirmed) {
            window.location.href = element.href;
        }
    });
    return false;
}

function confirmDelete(id, motif) {
    Swal.fire({
        title: 'Supprimer ces frais ?',
        html: 'Les frais <strong>' + motif + '</strong> seront supprimés définitivement.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#e03a3a',
        cancelButtonColor: '#2f6de1'
    }).then(function(result) {
        if (result.isConfirmed) {
            window.location.href = 'feesprocess.php?id=' + id + '&req=delete';
        }
    });
}
</script>

<?php include_once("footer.php"); ?>