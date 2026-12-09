<?php
session_start();
require_once("permission.php");
protectPage(['DD']);
require_once("config.php");
require_once("session_check.php");
$studentObj = new student();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:24px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s; text-decoration:none;
}
.btn-pro:hover { opacity:.88; }
.btn-print { background:var(--green); color:#fff; }

.filter-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:20px 24px;
    margin:0 16px 24px; box-shadow:0 1px 6px rgba(26,39,68,.05);
}
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px; }
.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
.btn-filter {
    display:inline-flex; align-items:center; gap:7px;
    padding:10px 20px; border-radius:7px; font-size:13px; font-weight:700;
    background:var(--accent); color:#fff; border:none; cursor:pointer; transition:opacity .15s;
}
.btn-filter:hover { opacity:.88; }
.btn-reset {
    display:inline-flex; align-items:center; gap:7px;
    padding:10px 16px; border-radius:7px; font-size:13px; font-weight:600;
    background:#f0f1f5; color:#444; border:1px solid var(--border);
    text-decoration:none; transition:.15s;
}
.btn-reset:hover { background:#e5e7ef; }

.report-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.05); margin:0 16px 32px;
}
.report-letterhead {
    display:flex; align-items:center; justify-content:space-between;
    padding:24px 28px; border-bottom:1px solid var(--border);
}
.report-letterhead img { height:48px; width:auto; }
.report-letterhead-center { text-align:center; }
.report-letterhead-center h2 { font-size:17px; font-weight:800; color:var(--navy); margin:0 0 2px; text-transform:uppercase; }
.report-letterhead-center .sub { font-size:12px; color:var(--muted); margin:0; }
.report-letterhead-center .title { font-size:13px; font-weight:700; color:var(--accent); margin:6px 0 2px; text-transform:uppercase; letter-spacing:.5px; }

.report-body { padding:24px 28px; }

.room-block { margin-bottom:32px; }
.room-block.page-break { page-break-before: always; }
.room-title {
    display:flex; align-items:center; gap:10px;
    padding:10px 16px; background:var(--navy); border-radius:8px;
    margin-bottom:10px;
}
.room-title i { color:#fff; font-size:14px; }
.room-title h5 { font-size:13px; font-weight:800; color:#fff; margin:0; text-transform:uppercase; letter-spacing:.6px; }
.room-title span { margin-left:auto; font-size:12px; color:rgba(255,255,255,.6); }

.report-table { width:100%; border-collapse:collapse; font-size:13px; }
.report-table thead tr { background:#f0f4ff; }
.report-table thead th { padding:9px 14px; color:var(--navy); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; border:1px solid var(--border); }
.report-table tbody td { padding:8px 14px; color:var(--text); border:1px solid var(--border); }
.report-table tbody tr:hover { background:#f5f7ff; }

.empty-state { text-align:center; padding:48px 20px; color:var(--muted); }
.empty-state i { font-size:40px; display:block; margin-bottom:12px; opacity:.4; }

.signature-block { padding:28px 0 0; text-align:right; font-size:13px; color:var(--text); }
.signature-block .role { color:var(--muted); font-size:12px; margin-top:36px; }
.signature-block .name { font-weight:800; color:var(--navy); margin-top:4px; }

@media print {
    .no-print, .page-header, .filter-card { display:none !important; }
    .midde_cont { background:#fff !important; }
    .report-card { box-shadow:none !important; border:none !important; margin:0 !important; }
    .room-block.page-break { page-break-before: always !important; }
    .report-table thead tr { background:#f2f2f2 !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .room-title { background:#1a2744 !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .footer{ display:none !important; }
    @page { size:A4; margin:12mm; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header no-print">
        <div>
            <h1><i class="fa fa-random" style="color:var(--accent);margin-right:10px;"></i>Mixage pour examens</h1>
            <span>Répartition aléatoire des élèves par salle</span>
        </div>
        <?php if (isset($_POST['rooms'])): ?>
            <button class="btn-pro btn-print" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
        <?php endif; ?>
    </div>

    <!-- Filtre -->
    <div class="filter-card no-print">
        <form method="POST">
            <div class="row">
                <div class="col-md-3">
                    <label class="field-label">Nombre de salles</label>
                    <input type="number" name="rooms" class="field-control" min="1" placeholder="Ex: 4" required>
                </div>
                <div class="col-md-4 d-flex align-items-end pb-1 gap-2">
                    <button type="submit" class="btn-filter"><i class="fa fa-random"></i> Générer</button>&nbsp;
                    <a href="student_mix.php" class="btn-reset">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>

    <div class="report-card" id="printArea">

        <div class="report-letterhead">
            <img src="images/logo/logo_black.png" alt="">
            <div class="report-letterhead-center">
                <h2>Institut de Goma</h2>
                <p class="sub">B.P : 64 GOMA</p>
                <div class="title">Liste d'affectation salles d'examen</div>
                <p class="sub">Année scolaire : <?= htmlspecialchars($activeYear['year']) ?></p>
                <p class="sub">Date d'impression : <?= date('d/m/Y H:i') ?></p>
            </div>
            <img src="images/logo/logo_min_edu_nc.png" alt="">
        </div>

        <div class="report-body">
            <?php if (isset($_POST['rooms'])):
                $rooms = (int)$_POST['rooms'];
                $mix   = $studentObj->mixStudentsByRooms($rooms);
                $roomNumber = 1;
                foreach ($mix as $room):
                    $pageBreakClass = $roomNumber > 1 ? 'page-break' : '';
            ?>
                <div class="room-block <?= $pageBreakClass ?>">
                    <div class="room-title">
                        <i class="fa fa-map-marker"></i>
                        <h5>Salle <?= $roomNumber ?></h5>
                        <span><?= count($room) ?> élève(s)</span>
                    </div>
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Post-nom</th>
                                <th>Prénom</th>
                                <th>Classe</th>
                                <th>Option</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($room as $student): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($student['fname']) ?></td>
                                    <td><?= htmlspecialchars($student['lname']) ?></td>
                                    <td><?= htmlspecialchars($student['sname']) ?></td>
                                    <td><?= htmlspecialchars($student['class']) ?></td>
                                    <td><?= htmlspecialchars($student['options']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php
                    $roomNumber++;
                endforeach;
            else: ?>
                <div class="empty-state">
                    <i class="fa fa-th-large"></i>
                    Indiquez le nombre de salles pour générer la répartition
                </div>
            <?php endif; ?>

            <?php if (isset($_POST['rooms'])): ?>
            <div class="signature-block">
                Fait à Goma, le <?= date('d/m/Y') ?>
                <div class="role">Le Directeur des Études</div>
                <div class="name"><?= htmlspecialchars($_SESSION['fname'].' '.$_SESSION['lname'].' '.$_SESSION['sname']) ?></div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>
</div>
<?php include_once("footer.php"); ?>