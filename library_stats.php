<?php
session_start();
require_once("permission.php");
protectPage(['library']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");
$data  = new library();
$stats = $data->getLibraryStats();
$maxBorrow = !empty($stats) ? max(array_column($stats, 'total_borrow')) : 1;
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --gold:#e8a020;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px;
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

table.table { width:100%; border-collapse:collapse; font-size:13.5px; }
table.table thead tr { background:var(--navy); }
table.table thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; }
table.table tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
table.table tbody tr:last-child { border-bottom:none; }
table.table tbody tr:hover { background:#f0f4ff; }
table.table tbody td { padding:11px 14px; color:var(--text); vertical-align:middle; }

.rank-badge {
    display:flex; align-items:center; justify-content:center;
    width:28px; height:28px; border-radius:50%;
    font-size:12px; font-weight:800;
}
.rank-1 { background:#fff3d6; color:#9a6000; }
.rank-2 { background:#e8ecf5; color:#5a6478; }
.rank-3 { background:#ffe8d6; color:#a05a20; }
.rank-other { background:#f0f1f5; color:var(--muted); }

.borrow-bar-wrap { display:flex; align-items:center; gap:10px; }
.borrow-bar-track { flex:1; height:8px; border-radius:99px; background:#eef0f6; overflow:hidden; max-width:180px; }
.borrow-bar-fill { height:100%; border-radius:99px; background:var(--accent); }
.borrow-count {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:32px; padding:2px 8px; border-radius:20px;
    font-size:12px; font-weight:800; background:#e6f9f0; color:#0e7044;
}
.empty-row { text-align:center; padding:40px; color:var(--muted); }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <h1><i class="fa fa-bar-chart" style="color:var(--accent);margin-right:10px;"></i>Statistiques</h1>
        <span>Livres les plus empruntés</span>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Classement des emprunts</h2>
                <span style="font-size:13px;color:var(--muted);"><?= count($stats) ?> livre(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Livre</th>
                            <th>Popularité</th>
                            <th style="text-align:center;">Emprunts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stats)): ?>
                            <tr><td colspan="4" class="empty-row">Aucune statistique disponible</td></tr>
                        <?php endif; ?>
                        <?php $i = 1; foreach ($stats as $row):
                            $rankClass = $i==1 ? 'rank-1' : ($i==2 ? 'rank-2' : ($i==3 ? 'rank-3' : 'rank-other'));
                            $pct = $maxBorrow > 0 ? round(($row['total_borrow'] / $maxBorrow) * 100) : 0;
                        ?>
                            <tr>
                                <td><span class="rank-badge <?= $rankClass ?>"><?= $i++ ?></span></td>
                                <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                                <td>
                                    <div class="borrow-bar-wrap">
                                        <div class="borrow-bar-track">
                                            <div class="borrow-bar-fill" style="width:<?= $pct ?>%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align:center;">
                                    <span class="borrow-count"><?= $row['total_borrow'] ?></span>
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