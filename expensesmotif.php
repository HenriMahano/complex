<?php
session_start();
require_once("permission.php");
protectPage(['Prefet']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$data = new expensemotif();
$all  = $data->getExpenseMotifs();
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
.btn-del { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 10px; }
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

table.table { width:100%; border-collapse:collapse; font-size:13.5px; }
table.table thead tr { background:var(--navy); }
table.table thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; }
table.table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
table.table tbody tr:last-child { border-bottom:none; }
table.table tbody tr:hover { background:#f0f4ff; }
table.table tbody td { padding:11px 14px; color:var(--text); vertical-align:middle; }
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
.btn-submit {
    width:100%; padding:12px; background:var(--green); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;
    transition:opacity .15s; margin-top:8px;
}
.btn-submit:hover { opacity:.88; }
.modal-footer-pro { padding:14px 26px; border-top:1px solid var(--border); background:var(--surface); text-align:center; }
.modal-footer-pro img { height:26px; width:auto; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-info-circle" style="color:var(--accent);margin-right:10px;"></i>Motifs de dépense</h1>
            <span>Catégories utilisées pour enregistrer les dépenses</span>
        </div>
        <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#myModal">
            <i class="fa fa-plus"></i> Ajouter un motif
        </button>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Liste des motifs</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($all) ?> motif(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Motif</th>
                            <th>Statut</th>
                            <th>Créé le</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all as $val): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($val['motif']) ?></strong></td>
                                <td>
                                    <?php if ($val['is_active'] == 'inactive'): ?>
                                        <a class="btn-pro btn-activate"
                                           href="expensemotifprocess?id=<?= $val['id'] ?>&req=activate"
                                           onclick="return confirmer(event,this,'Activer ce motif ?','Il sera mis actif.','question')">
                                            <i class="fa fa-times"></i> Inactif
                                        </a>
                                    <?php else: ?>
                                        <a class="btn-pro btn-deactivate"
                                           href="expensemotifprocess?id=<?= $val['id'] ?>&req=desactivate"
                                           onclick="return confirmer(event,this,'Désactiver ce motif ?','Il sera mis désactivé.','question')">
                                            <i class="fa fa-check"></i> Actif
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:12px;color:var(--muted);"><?= date('d/m/Y H:i', strtotime($val['date'])) ?></td>
                                <td>
                                    <div class="action-group">
                                        <a class="btn-pro btn-del"
                                           href="expensemotifprocess?id=<?= $val['id'] ?>&req=delete"
                                           onclick="return confirmer(event,this,'Supprimer ce motif ?','Cette action est irréversible.','warning')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Modal Ajouter Motif -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-plus" style="margin-right:8px;"></i>Ajouter un motif de dépense</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="expensemotifprocess.php" method="POST">
                    <div class="field-group">
                        <label class="field-label">Motif de dépense *</label>
                        <input type="text" name="motif" class="field-control" placeholder="Ex: Fournitures de bureau" required>
                    </div>
                    <button type="submit" name="submit" class="btn-submit">
                        <i class="fa fa-check"></i> Ajouter le motif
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
    Swal.fire({ title, text:message, icon, showCancelButton:true, confirmButtonText:'Oui', cancelButtonText:'Annuler', confirmButtonColor: icon === 'warning' ? '#e03a3a' : '#2f6de1' })
        .then(r => { if (r.isConfirmed) window.location.href = element.href; });
    return false;
}
</script>
<?php include_once("footer.php"); ?>