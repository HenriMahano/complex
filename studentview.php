<?php
session_start();
require_once("permission.php");
protectPage(['DE','DD','Prefet']);
require_once("session_check.php");
require_once("config.php");
$stuObj = new student();
$record = $stuObj->fetchOneById($_GET['id']);
include_once("head.php");
include_once("nav.php");
?>

<style>
    :root {
        --navy:   #1a2744;
        --accent: #2f6de1;
        --gold:   #e8a020;
        --surface:#f5f7fb;
        --card:   #ffffff;
        --border: #dde3ef;
        --text:   #1c2333;
        --muted:  #6b7694;
        --radius: 12px;
    }

    .midde_cont { background: var(--surface); min-height: 100vh; }

    /* ── Toolbar ── */
    .view-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 32px;
        background: var(--card);
        border-bottom: 1px solid var(--border);
        margin-bottom: 32px;
    }
    .view-toolbar h1 {
        font-size: 18px;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
    }
    .toolbar-actions { display: flex; gap: 10px; }

    .btn-pro {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 7px;
        font-size: 13px; font-weight: 600;
        border: none; cursor: pointer;
        transition: opacity .15s, transform .1s;
        text-decoration: none;
    }
    .btn-pro:active { transform: scale(.97); }
    .btn-back   { background: #f0f1f5; color: #444; border: 1px solid var(--border); }
    .btn-back:hover { background: #e5e7ef; }
    .btn-print  { background: var(--accent); color: #fff; }
    .btn-print:hover { opacity: .88; color: #fff; }

    /* ── Profile card ── */
    .profile-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(26,39,68,.07);
        margin-bottom: 24px;
    }
    .profile-banner {
        height: 110px;
        background: linear-gradient(135deg, var(--navy) 0%, #2d4a9e 100%);
        position: relative;
    }
    .profile-banner-accent {
        position: absolute; right: 0; top: 0; bottom: 0; width: 40%;
        background: linear-gradient(135deg, transparent 0%, rgba(47,109,225,.35) 100%);
    }
    .profile-body {
        padding: 0 32px 32px;
        display: flex;
        gap: 28px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .profile-avatar-wrap {
        margin-top: -52px;
        flex-shrink: 0;
    }
    .profile-avatar {
        width: 104px; height: 104px;
        border-radius: 50%;
        border: 4px solid var(--card);
        object-fit: cover;
        box-shadow: 0 4px 16px rgba(26,39,68,.18);
        background: #e8ecf8;
        display: flex; align-items: center; justify-content: center;
        font-size: 40px; color: var(--muted);
    }
    .profile-avatar img {
        width: 104px; height: 104px;
        border-radius: 50%;
        object-fit: cover;
    }
    .profile-info { flex: 1; padding-top: 16px; min-width: 200px; }
    .profile-name {
        font-size: 24px; font-weight: 800;
        color: var(--navy); margin: 0 0 4px;
        letter-spacing: -.3px;
    }
    .profile-sub {
        font-size: 14px; color: var(--muted); margin: 0;
    }
    .badge-class {
        display: inline-block;
        background: #eef4ff;
        color: var(--accent);
        border: 1px solid #c5d5f8;
        border-radius: 20px;
        padding: 3px 12px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    /* ── Info grid ── */
    .info-section {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px 32px;
        margin-bottom: 24px;
        box-shadow: 0 1px 6px rgba(26,39,68,.05);
    }
    .info-section-title {
        font-size: 11px; font-weight: 800;
        color: var(--muted); text-transform: uppercase;
        letter-spacing: 1px; margin: 0 0 20px;
        padding-bottom: 12px; border-bottom: 1px solid var(--border);
    }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .info-label {
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; color: var(--muted); margin-bottom: 4px;
    }
    .info-value {
        font-size: 15px; font-weight: 600; color: var(--text);
    }
    .badge-sex {
        display: inline-block; padding: 3px 12px;
        border-radius: 20px; font-size: 13px; font-weight: 700;
    }
    .badge-M { background: #e6f0ff; color: #1a5fd1; }
    .badge-F { background: #fce8f3; color: #b0278a; }

    /* ── History table ── */
    .history-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .history-table thead tr { background: var(--navy); }
    .history-table thead th {
        padding: 12px 16px; color: #fff;
        font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .5px;
        text-align: left;
    }
    .history-table tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
    .history-table tbody tr:hover { background: #f0f4ff; }
    .history-table tbody tr:last-child { border-bottom: none; }
    .history-table tbody td { padding: 12px 16px; color: var(--text); }
    .status-badge {
        display: inline-block; padding: 3px 10px;
        border-radius: 20px; font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .3px;
    }
    .status-actif   { background: #e6f9f0; color: #0e8a50; }
    .status-default { background: #f0f1f5; color: #555; }

    /* ── Print ── */
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        #printArea { position: relative; left: 0; top: 0; width: 100%; }
        .view-toolbar, .btn-pro { display: none !important; }

        .profile-banner { background: #1a2744 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .profile-name { font-size: 20px; }
        .info-section { box-shadow: none; border: 1px solid #ccc; }
    }
</style>

<div class="midde_cont">
    <div class="container-fluid px-0">

        <!-- Toolbar -->
        <div class="view-toolbar">
            <h1><i class="fa fa-id-card" style="color:var(--accent);margin-right:10px;"></i>Fiche de l'élève</h1>
            <div class="toolbar-actions">
                <button class="btn-pro btn-print" onclick="window.print()">
                    <i class="fa fa-print"></i> Imprimer
                </button>
                <a class="btn-pro btn-back" href="student?<?= http_build_query($_GET) ?>">
                    <i class="fa fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>

        <div class="px-3 px-md-4" id="printArea">

            <!-- Profile card -->
            <div class="profile-card">
                <div class="profile-banner">
                    <div class="profile-banner-accent"></div>
                </div>
                <div class="profile-body">
                    <div class="profile-avatar-wrap">
                        <div class="profile-avatar">
                            <?php if (!empty($record['image'])): ?>
                                <img src="images/student/<?= htmlspecialchars($record['image']) ?>"
                                     alt="<?= htmlspecialchars($record['fname']) ?>">
                            <?php else: ?>
                                <i class="fa fa-user"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="profile-info">
                        <h2 class="profile-name">
                            <?= htmlspecialchars($record['fname'] . ' ' . $record['lname'] . ' ' . $record['sname']) ?>
                        </h2>
                        <p class="profile-sub">Matricule&nbsp; <strong><?= htmlspecialchars($record['matricule']) ?></strong></p>
                        <span class="badge-class">
                            <?= htmlspecialchars($record['class']) ?> &mdash; <?= htmlspecialchars($record['options']) ?>
                        </span>
                    </div>
                    <div style="padding-top:16px;text-align:right;">
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Année scolaire</div>
                        <div style="font-size:20px;font-weight:800;color:var(--navy);"><?= htmlspecialchars($record['year']) ?></div>
                    </div>
                </div>
            </div>

            <!-- Informations personnelles -->
<div class="info-section">

    <div class="info-section-title">Informations personnelles</div>

    <div class="info-grid">

        <!-- Sexe -->
        <div class="info-item">
            <div class="info-label">Sexe</div>
            <div class="info-value">
                <span class="badge-sex badge-<?= htmlspecialchars($record['sex']) ?>">
                    <?= $record['sex'] === 'M' ? 'Masculin' : 'Féminin' ?>
                </span>
            </div>
        </div>

        <!-- Lieu de naissance -->
        <div class="info-item">
            <div class="info-label">Lieu de naissance</div>
            <div class="info-value"><?= htmlspecialchars($record['pob']) ?></div>
        </div>

        <!-- Date de naissance -->
        <div class="info-item">
            <div class="info-label">Date de naissance</div>
            <div class="info-value">
                <?= htmlspecialchars($record['dob']) ?>
            </div>
        </div>
 <!-- Adresse -->
        <div class="info-item">
            <div class="info-label">Adresse</div>
            <div class="info-value">
                <?= htmlspecialchars($record['address']) ?>
            </div>
        </div>
        <!-- Téléphone -->
        <div class="info-item">
            <div class="info-label">N° Responsable</div>
            <div class="info-value">
                <i class="fa fa-phone" style="margin-right:5px;"></i>
                <?= htmlspecialchars($record['phone']) ?>
            </div>
        </div>

        <!-- École de provenance -->
        <div class="info-item">
            <div class="info-label">École de provenance</div>
            <div class="info-value">
                <?= htmlspecialchars($record['provschool']) ?>
            </div>
        </div>

        <!-- PÈRE (concat nom + profession) -->
        <div class="info-item">
            <div class="info-label">Père</div>
            <div class="info-value">
                <?= htmlspecialchars($record['father']) ?>
                <?php if (!empty($record['fatherprofession'])): ?>
                    (<?= htmlspecialchars($record['fatherprofession']) ?>)
                <?php endif; ?>
            </div>
        </div>

        <!-- MÈRE (concat nom + profession) -->
        <div class="info-item">
            <div class="info-label">Mère</div>
            <div class="info-value">
                <?= htmlspecialchars($record['mother']) ?>
                <?php if (!empty($record['motherprofession'])): ?>
                    (<?= htmlspecialchars($record['motherprofession']) ?>)
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

            <!-- Historique -->
            <div class="info-section">
                <div class="info-section-title">Historique de changement de classe</div>
                <?php $history = $stuObj->getClassHistory($record['id']); ?>
                <?php if (empty($history)): ?>
                    <p style="color:var(--muted);font-size:14px;margin:0;">Aucun changement de classe enregistré.</p>
                <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Année scolaire</th>
                                    <th>Classe</th>
                                    <th>Option</th>
                                    <th>Statut</th>
                                    <th>Date de changement</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $h): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($h['year']) ?></strong></td>
                                        <td><?= htmlspecialchars($h['class']) ?></td>
                                        <td><?= htmlspecialchars($h['options']) ?></td>
                                        <td>
                                            <?php
                                            $cls = strtolower($h['status']) === 'actif' ? 'status-actif' : 'status-default';
                                            ?>
                                            <span class="status-badge <?= $cls ?>">
                                                <?= htmlspecialchars($h['status']) ?>
                                            </span>
                                        </td>
                                        <td style="color:var(--muted);font-size:13px;">
                                            <?= date('d/m/Y  H:i', strtotime($h['changed_at'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div><!-- /printArea -->
    </div>
</div>

<?php include_once("footer.php"); ?>
