<?php
session_start();
require_once("permission.php");
protectPage(['library']);
require_once("session_check.php");
require_once("config.php");
$data  = new library();
$books = $data->getBooks();
include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --red:#e03a3a; --surface:#f5f7fb; --card:#fff;
    --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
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
    border:none; cursor:pointer; transition:opacity .15s, transform .1s;
    text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-primary-pro { background:var(--accent); color:#fff; }
.btn-primary-pro:hover { opacity:.88; color:#fff; }
.btn-borrow  { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 12px; }
.btn-borrow:hover { background:#dde8ff; }
.btn-unavail { background:#f5f5f5; color:#aaa; border:1px solid #e0e0e0; font-size:12px; padding:6px 12px; cursor:not-allowed; pointer-events:none; }
.btn-del     { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 12px; }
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

#bookTable { width:100%; border-collapse:collapse; font-size:13.5px; }
#bookTable thead tr { background:var(--navy); }
#bookTable thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; }
#bookTable tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
#bookTable tbody tr:last-child { border-bottom:none; }
#bookTable tbody tr:hover { background:#f0f4ff; }
#bookTable tbody td { padding:11px 14px; color:var(--text); vertical-align:middle; }

.qty-badge {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:28px; height:22px; border-radius:6px;
    font-size:12px; font-weight:700; padding:0 6px;
}
.qty-ok  { background:#e6f9f0; color:#0e7044; }
.qty-low { background:#fff0f0; color:var(--red); }

.action-group { display:flex; gap:6px; align-items:center; }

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
            <h1><i class="fa fa-book" style="color:var(--accent);margin-right:10px;"></i>Bibliothèque</h1>
            <span>Gestion du catalogue de livres — <?= count($books) ?> livre(s)</span>
        </div>
        <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#addBook">
            <i class="fa fa-plus"></i> Ajouter un livre
        </button>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Catalogue</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($books) ?> entrée(s)</span>
            </div>
            <div class="table-responsive">
                <table id="bookTable" class="table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Étagère</th>
                            <th>Quantité</th>
                            <th>Disponible</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($book['title']) ?></strong></td>
                                <td style="color:var(--muted);font-size:13px;"><?= htmlspecialchars($book['author']) ?></td>
                                <td style="font-size:13px;"><?= htmlspecialchars($book['shelf']) ?></td>
                                <td><span class="qty-badge qty-ok"><?= (int)$book['quantity'] ?></span></td>
                                <td>
                                    <span class="qty-badge <?= $book['available'] > 0 ? 'qty-ok' : 'qty-low' ?>">
                                        <?= (int)$book['available'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group" style="justify-content:center;">
                                        <?php if ($book['available'] <= 0): ?>
                                            <span class="btn-pro btn-unavail">
                                                <i class="fa fa-ban"></i> Indisponible
                                            </span>
                                        <?php else: ?>
                                            <a class="btn-pro btn-borrow" href="borrow?id=<?= $book['id'] ?>">
                                                <i class="fa fa-hand-o-right"></i> Emprunter
                                            </a>
                                        <?php endif; ?>
                                        <button class="btn-pro btn-del"
                                                onclick="deleteBook(<?= $book['id'] ?>,'<?= addslashes($book['title']) ?>')">
                                            <i class="fa fa-trash"></i>
                                        </button>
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

<!-- Modal Ajouter Livre -->
<div class="modal fade" id="addBook" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-plus" style="margin-right:8px;"></i>Ajouter un livre</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="bookprocess.php" method="POST">
                    <div class="field-group">
                        <label class="field-label">Titre *</label>
                        <input type="text" name="title" class="field-control" placeholder="Titre du livre" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Auteur *</label>
                        <input type="text" name="author" class="field-control" placeholder="Nom de l'auteur" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Étagère *</label>
                                <input type="text" name="shelf" class="field-control" placeholder="Ex: A1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Quantité *</label>
                                <input type="number" name="quantity" class="field-control" placeholder="0" min="1" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="addBook" class="btn-submit">
                        <i class="fa fa-check"></i> Enregistrer le livre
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
    $('#bookTable').DataTable({
        order:[[0,'asc']],
        columnDefs:[{orderable:false,targets:[5]}],
        paging:true, searching:true, info:true, pageLength:50,
        language:{search:"Rechercher :",lengthMenu:"Afficher _MENU_ livres",info:"_START_ à _END_ sur _TOTAL_",paginate:{next:"Suivant",previous:"Précédent"}}
    });
    $("[data-toggle=tooltip]").tooltip();
});

function deleteBook(id, title) {
    Swal.fire({
        title:'Supprimer ce livre ?',
        html:'<strong>' + title + '</strong> sera supprimé définitivement.',
        icon:'warning', showCancelButton:true,
        confirmButtonText:'Supprimer', cancelButtonText:'Annuler',
        confirmButtonColor:'#e03a3a', cancelButtonColor:'#2f6de1'
    }).then(r => { if (r.isConfirmed) window.location.href = 'bookprocess.php?id=' + id + '&req=delete'; });
}
</script>
<?php include_once("footer.php"); ?>