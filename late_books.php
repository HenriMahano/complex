<?php
session_start();
require_once("permission.php");
protectPage(['library']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$data = new library();
$late = $data->getLateBooks();
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:6px 12px; border-radius:7px; font-size:12px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s; text-decoration:none;
}
.btn-pro:hover { opacity:.88; }
.btn-return { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }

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
table.table tbody tr:hover { background:#fff5f5; }
table.table tbody td { padding:11px 14px; color:var(--text); vertical-align:middle; }

.late-badge {
    display:inline-flex; align-items:center; gap:6px;
    background:#fff0f0; color:var(--red); border:1px solid #f5b8b8;
    border-radius:20px; padding:3px 12px; font-size:12px; font-weight:700;
}
.empty-row { text-align:center; padding:40px; color:var(--muted); }
.empty-row i { font-size:36px; display:block; margin-bottom:10px; opacity:.4; color:var(--green); }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <h1><i class="fa fa-exclamation-triangle" style="color:var(--red);margin-right:10px;"></i>Livres en retard</h1>
        <span><?= count($late) ?> livre(s) à récupérer auprès des élèves</span>
    </div>

    <div class="px-3 px-md-4">

        <div class="card-pro">
            <div class="card-head">
                <h2>Emprunts en retard</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($late) ?> entrée(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Élève</th>
                            <th>Classe</th>
                            <th>Livre</th>
                            <th>Date emprunt</th>
                            <th>Date limite</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($late)): ?>
                            <tr><td colspan="7" class="empty-row"><i class="fa fa-check-circle"></i>Aucun livre en retard</td></tr>
                        <?php endif; ?>
                        <?php $i = 1; foreach ($late as $row): ?>
                            <tr>
                                <td style="color:var(--muted);"><?= $i++ ?></td>
                                <td><strong><?= htmlspecialchars($row['fname'].' '.$row['lname'].' '.$row['sname']) ?></strong></td>
                                <td style="font-size:13px;"><?= htmlspecialchars($row['class_option']) ?></td>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td style="color:var(--muted);font-size:12px;"><?= date('d/m/Y', strtotime($row['borrow_date'])) ?></td>
                                <td>
                                    <span class="late-badge">
                                        <i class="fa fa-clock-o"></i> <?= date('d/m/Y', strtotime($row['due_date'])) ?>
                                    </span>
                                </td>
                                <td style="text-align:center;">
                                    <a class="btn-pro btn-return"
                                       href="borrowprocess?id=<?= $row['id'] ?>&book_id=<?= $row['book_id'] ?>&req=return">
                                        <i class="fa fa-undo"></i> Retour
                                    </a>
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
<?php include_once("footer.php"); ?>