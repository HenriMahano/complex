<?php
session_start();
require_once("permission.php");
protectPage(['Admin']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");
$userObj     = new User();
$allUsers    = $userObj->getAllUsers();
$onlineUsers = $userObj->getOnlineUsers();
include_once("nav.php");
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
    padding:22px 32px 18px;
    background:var(--card); border-bottom:1px solid var(--border);
    margin-bottom:28px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }
.header-actions { display:flex; gap:8px; }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px;
    font-size:13px; font-weight:600;
    border:none; cursor:pointer;
    transition:opacity .15s, transform .1s;
    text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-primary-pro { background:var(--accent); color:#fff; }
.btn-primary-pro:hover { opacity:.88; color:#fff; }
.btn-dark-pro { background:#1c2333; color:#fff; }
.btn-dark-pro:hover { opacity:.82; color:#fff; }
.btn-activate   { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; font-size:12px; padding:6px 12px; }
.btn-activate:hover { background:#fff0d0; }
.btn-deactivate { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; font-size:12px; padding:6px 12px; }
.btn-deactivate:hover { background:#d0f5e6; }
.btn-restore    { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 12px; }
.btn-restore:hover { background:#dde8ff; }

.card-pro {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.card-head {
    padding:16px 24px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
}
.card-head h2 {
    font-size:12px; font-weight:800;
    text-transform:uppercase; letter-spacing:.6px;
    color:var(--navy); margin:0;
}

/* Table */
#userTable { width:100%; border-collapse:collapse; font-size:13.5px; }
#userTable thead tr { background:var(--navy); }
#userTable thead th {
    padding:12px 14px; color:#fff;
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.5px; text-align:left;
}
#userTable tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
#userTable tbody tr:last-child { border-bottom:none; }
#userTable tbody tr:hover { background:#f0f4ff; }
#userTable tbody td { padding:11px 14px; color:var(--text); vertical-align:middle; }

.user-avatar {
    width:40px; height:40px; border-radius:50%;
    object-fit:cover; border:2px solid var(--border);
}
.avatar-placeholder {
    width:40px; height:40px; border-radius:50%;
    background:#e8ecf8; display:flex;
    align-items:center; justify-content:center;
    color:var(--muted); font-size:18px;
}

.badge-fonction {
    display:inline-block; background:#eef4ff; color:var(--accent);
    border:1px solid #c5d5f8; border-radius:20px;
    padding:2px 10px; font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.3px;
}
.action-group { display:flex; gap:6px; align-items:center; }

/* Modal */
.modal-content { border:none; border-radius:14px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.18); }
.modal-header-pro {
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    padding:20px 26px;
    display:flex; align-items:center; justify-content:space-between;
}
.modal-header-pro h4 { color:#fff; font-size:16px; font-weight:700; margin:0; }
.modal-header-pro .close { color:rgba(255,255,255,.7); font-size:22px; background:none; border:none; cursor:pointer; }
.modal-header-pro .close:hover { color:#fff; }
.modal-body { padding:26px; }

.field-group { margin-bottom:16px; }
.field-label {
    font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px;
}
.field-control {
    width:100%; padding:10px 13px;
    border:1.5px solid var(--border); border-radius:7px;
    font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s;
    box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
select.field-control {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:34px;
}

.info-note {
    background:#fff8ec; border:1px solid #f0c060; border-radius:8px;
    padding:10px 14px; font-size:12px; color:#7a5000;
    margin-bottom:16px; display:flex; align-items:center; gap:8px;
}
.info-note i { flex-shrink:0; }

.btn-submit {
    width:100%; padding:12px; background:var(--green); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center;
    justify-content:center; gap:8px; transition:opacity .15s; margin-top:8px;
}
.btn-submit:hover { opacity:.88; }

.modal-footer-pro {
    padding:14px 26px; border-top:1px solid var(--border);
    background:var(--surface); text-align:center;
}
.modal-footer-pro img { height:26px; width:auto; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-users" style="color:var(--accent);margin-right:10px;"></i>Utilisateurs</h1>
            <span>Gestion des comptes — <?= count($allUsers) ?> utilisateur(s)</span>
        </div>
        <div class="header-actions">
            <button class="btn-pro btn-dark-pro" id="backBtn">
                <i class="fa fa-database"></i> Sauvegarder la base
            </button>
            <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#userModal">
                <i class="fa fa-plus"></i> Ajouter un utilisateur
            </button>
        </div>
    </div>

    <div class="px-3 px-md-4">

        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Liste des utilisateurs</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($onlineUsers) ?> en ligne</span>
            </div>
            <div class="table-responsive">
                <table id="userTable" class="table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nom complet</th>
                            <th>Fonction</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($allUsers)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:32px;color:var(--muted);">
                                    Aucun utilisateur trouvé
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($allUsers as $user): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($user['image'])): ?>
                                        <img src="images/user/<?= htmlspecialchars($user['image']) ?>"
                                             class="user-avatar" alt="">
                                    <?php else: ?>
                                        <div class="avatar-placeholder"><i class="fa fa-user"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($user['user_fname'].' '.$user['user_lname']) ?></strong>
                                    <div style="font-size:12px;color:var(--muted);"><?= htmlspecialchars($user['user_sname']) ?></div>
                                </td>
                                <td><span class="badge-fonction"><?= htmlspecialchars($user['fonction']) ?></span></td>
                                <td style="font-size:13px;color:var(--muted);"><?= htmlspecialchars($user['phone'] ?: '—') ?></td>
                                <td>
                                    <?php if ($user['active'] == 0): ?>
                                        <a class="btn-pro btn-activate"
                                           href="userprocess?id=<?= $user['id'] ?>&req=activate"
                                           onclick="return confirmer(event,this,'Activer ce compte ?','Ce compte sera actif.','question')">
                                            <i class="fa fa-times"></i> Inactif
                                        </a>
                                    <?php else: ?>
                                        <a class="btn-pro btn-deactivate"
                                           href="userprocess?id=<?= $user['id'] ?>&req=desactivate"
                                           onclick="return confirmer(event,this,'Désactiver ?','Ce compte sera désactivé.','question')">
                                            <i class="fa fa-check"></i> Actif
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-group" style="justify-content:center;">
                                        <a class="btn-pro btn-restore"
                                           href="userprocess?id=<?= $user['id'] ?>&req=restaure"
                                           onclick="return confirmer(event,this,'Restaurer le mot de passe ?','Le mot de passe sera réinitialisé. user1234 par defaut','question')">
                                            <i class="fa fa-history"></i> Restaurer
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

<!-- ══ MODAL AJOUTER UTILISATEUR ══ -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header-pro">
                <h4><i class="fa fa-user-plus" style="margin-right:8px;"></i>Nouvel utilisateur</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div class="info-note">
                    <i class="fa fa-info-circle"></i>
                    Le mot de passe par défaut est: <strong>user1234</strong>. L'utilisateur devra le changer à la première connexion.
                </div>

                <form action="userprocess" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="pwd" value="user1234">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="field-group">
                                <label class="field-label">Nom d'utilisateur</label>
                                <input type="text" name="username" class="field-control"
                                       placeholder="En un seul mot" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Nom *</label>
                                <input type="text" name="user_fname" class="field-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Post-nom *</label>
                                <input type="text" name="user_lname" class="field-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Prénom</label>
                                <input type="text" name="user_sname" class="field-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Téléphone</label>
                                <input type="text" name="phone" class="field-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="field-group">
                                <label class="field-label">Fonction *</label>
                                <select name="fonction" class="field-control" required>
                                    <option value="">— Choisir —</option>
                                    <option value="Prefet">Préfet des études</option>
                                    <option value="DE">Directeur des études</option>
                                    <option value="Comptable">Comptable</option>
                                    <option value="DD">Directeur de discipline</option>
                                    <option value="library">Bibliothécaire</option>
                                    <option value="Cyber_IT">Cyber IT</option>
                                    <option value="Teacher">Enseignant</option>
                                    <option value="Secretaire">Secrétaire</option>
                                    <option value="attendance">Gestion des présences</option>
                                    <option value="Voter">Machine à voter</option>
                                    
                                    <option value="Admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="field-group">
                                <label class="field-label">Photo</label>
                                <input type="file" name="image" class="field-control" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="addUser" class="btn-submit">
                        <i class="fa fa-check"></i> Créer l'utilisateur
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
$(document).ready(function () {
    $('#userTable').DataTable({
        paging:true, searching:true, info:true, pageLength:25,
        language:{
            search:"Rechercher :",
            lengthMenu:"Afficher _MENU_ utilisateurs",
            info:"_START_ à _END_ sur _TOTAL_",
            paginate:{next:"Suivant",previous:"Précédent"}
        }
    });
    $("[data-toggle=tooltip]").tooltip();
});

function confirmer(e, element, title, message, icon) {
    e.preventDefault();
    Swal.fire({
        title, text:message, icon,
        showCancelButton:true,
        confirmButtonText:'Oui', cancelButtonText:'Annuler',
        confirmButtonColor:'#2f6de1'
    }).then(r => { if (r.isConfirmed) window.location.href = element.href; });
    return false;
}

// Backup
document.getElementById('backBtn').addEventListener('click', function () {
    Swal.fire({
        title:'Sauvegarder la base ?',
        text:'Un fichier de sauvegarde sera généré.',
        icon:'question',
        showCancelButton:true,
        confirmButtonText:'Oui, sauvegarder',
        cancelButtonText:'Annuler',
        confirmButtonColor:'#1c2333'
    }).then(r => {
        if (r.isConfirmed) {
            const f = document.createElement('form');
            f.method = 'post'; f.action = 'backup.php';
            document.body.appendChild(f); f.submit();
        }
    });
});
</script>

<?php include_once("footer.php"); ?>