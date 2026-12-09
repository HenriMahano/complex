<?php
session_start();
require_once("permission.php");
protectPage(['Comptable', 'Prefet']);
require_once("session_check.php");
require_once("config.php");
$paymentObj = new payment();
$yearObj = new schoolyear();
$activeYear = $yearObj->getActiveYear();

$students = [];
$percent = $_GET['percent'] ?? null;
if ($percent) {
    $students = $paymentObj->getEligibleStudents($percent);
}

include_once("head.php");
include_once("nav.php");
?>

<style>
    :root {
        --navy: #1a2744;
        --accent: #2f6de1;
        --green: #1baa72;
        --surface: #f5f7fb;
        --card: #fff;
        --border: #dde3ef;
        --text: #1c2333;
        --muted: #6b7694;
        --radius: 10px;
    }

    .midde_cont {
        background: var(--surface);
        min-height: 100vh;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 22px 32px 18px;
        background: var(--card);
        border-bottom: 1px solid var(--border);
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header h1 {
        font-size: 20px;
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 2px;
    }

    .page-header span {
        font-size: 13px;
        color: var(--muted);
    }

    .btn-pro {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: opacity .15s;
        text-decoration: none;
    }

    .btn-pro:hover {
        opacity: .88;
    }

    .btn-print {
        background: var(--green);
        color: #fff;
    }

    .filter-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 24px;
        margin: 0 16px 24px;
        box-shadow: 0 1px 6px rgba(26, 39, 68, .05);
    }

    .field-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: var(--muted);
        display: block;
        margin-bottom: 5px;
    }

    .field-control {
        width: 100%;
        padding: 10px 13px;
        border: 1.5px solid var(--border);
        border-radius: 7px;
        font-size: 14px;
        color: var(--text);
        background: #fff;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        box-sizing: border-box;
    }

    .field-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(47, 109, 225, .14);
    }

    .btn-filter {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        background: var(--accent);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: opacity .15s;
    }

    .btn-filter:hover {
        opacity: .88;
    }

    .report-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(26, 39, 68, .05);
        margin: 0 16px 32px;
    }

    .report-letterhead {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 28px;
        border-bottom: 2px solid var(--navy);
        background: #f8f9fc;
    }

    .report-letterhead img {
        height: 48px;
        width: auto;
    }

    .report-letterhead-center {
        text-align: center;
        flex: 1;
        padding: 0 20px;
    }

    .report-letterhead-center h2 {
        font-size: 20px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 2px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .report-letterhead-center .sub {
        font-size: 12px;
        color: var(--muted);
        margin: 0;
    }

    .report-letterhead-center .title {
        font-size: 15px;
        font-weight: 700;
        color: var(--accent);
        margin: 8px 0 4px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-top: 1px solid var(--border);
        padding-top: 8px;
    }

    .report-letterhead-center .meta {
        font-size: 11px;
        color: var(--muted);
        margin: 0;
    }

    .report-body {
        padding: 24px 28px;
    }

    .class-group {
        margin-bottom: 28px;
        page-break-inside: avoid;
    }

    .class-group-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 18px;
        background: linear-gradient(135deg, var(--navy) 0%, #2d4a9e 100%);
        border-radius: 8px 8px 0 0;
        margin-bottom: 0;
    }

    .class-group-title h5 {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .class-group-title .badge {
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 14px;
        border-radius: 20px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .report-table thead tr {
        background: #eef4ff;
        border-bottom: 2px solid var(--accent);
    }

    .report-table thead th {
        padding: 10px 14px;
        color: var(--navy);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .report-table tbody tr {
        border-bottom: 1px solid #f0f2f7;
        transition: background 0.1s;
    }

    .report-table tbody tr:hover {
        background: #f8f9fc;
    }

    .report-table tbody td {
        padding: 9px 14px;
        color: var(--text);
    }

    .report-table tbody tr:last-child {
        border-bottom: 2px solid var(--accent);
    }

    .grand-total {
        background: linear-gradient(135deg, var(--green) 0%, #0e8a5a 100%);
        border-radius: 10px;
        padding: 18px 24px;
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .grand-total-label {
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .grand-total-value {
        color: #fff;
        font-size: 24px;
        font-weight: 800;
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: var(--muted);
    }

    .empty-state i {
        font-size: 40px;
        display: block;
        margin-bottom: 12px;
        opacity: 0.4;
    }

    .signature-block {
        padding: 30px 0 10px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        border-top: 2px solid var(--border);
        margin-top: 20px;
    }

    .signature-block .left {
        font-size: 12px;
        color: var(--muted);
    }

    .signature-block .right {
        text-align: center;
        min-width: 200px;
    }

    .signature-block .right .line {
        border-top: 1px solid var(--text);
        width: 200px;
        margin: 30px auto 4px;
    }

    .signature-block .right .role {
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0;
    }

    .signature-block .right .name {
        font-weight: 800;
        color: var(--navy);
        font-size: 14px;
        margin-top: 4px;
    }

    /* --- STYLES D'IMPRESSION PROFESSIONNELS --- */
    @media print {
        /* Masquer les éléments non imprimables */
        .no-print {
            display: none !important;
        }

        /* Réinitialiser le body pour l'impression */
        body {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .midde_cont {
            background: #fff !important;
            min-height: auto !important;
            padding: 0 !important;
        }

        .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
        }

        /* La zone d'impression */
        #printArea {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 15px !important;
            background: #fff !important;
        }

        .report-card {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
            border-radius: 0 !important;
            background: #fff !important;
        }

        .report-letterhead {
            padding: 15px 20px !important;
            border-bottom: 3px solid var(--navy) !important;
            background: #fff !important;
        }

        .report-letterhead img {
            height: 55px !important;
        }

        .report-letterhead-center h2 {
            font-size: 22px !important;
            color: #000 !important;
        }

        .report-letterhead-center .title {
            font-size: 16px !important;
            color: var(--navy) !important;
            border-top: 2px solid var(--navy) !important;
            padding-top: 10px !important;
        }

        .report-body {
            padding: 20px 20px !important;
        }

        /* Gestion des sauts de page */
        .class-group {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-bottom: 30px !important;
        }

        .class-group:first-child {
            page-break-before: auto !important;
            break-before: auto !important;
        }

        .class-group-title {
            background: var(--navy) !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color: #fff !important;
            border-radius: 0 !important;
            padding: 10px 16px !important;
        }

        .class-group-title h5 {
            color: #fff !important;
        }

        .class-group-title .badge {
            background: rgba(255, 255, 255, 0.2) !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .report-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 11px !important;
        }

        .report-table thead {
            display: table-header-group !important;
        }

        .report-table thead tr {
            background: #eef4ff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            border-bottom: 2px solid var(--navy) !important;
        }

        .report-table thead th {
            color: var(--navy) !important;
            font-size: 10px !important;
            padding: 6px 10px !important;
            border-bottom: 2px solid var(--navy) !important;
        }

        .report-table tbody td {
            padding: 5px 10px !important;
            font-size: 11px !important;
            border-bottom: 1px solid #ddd !important;
        }

        .report-table tbody tr:last-child td {
            border-bottom: 2px solid var(--navy) !important;
        }

        .report-table tbody tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .grand-total {
            background: var(--green) !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            border-radius: 0 !important;
            padding: 12px 20px !important;
            margin-top: 15px !important;
        }

        .grand-total-label {
            color: #fff !important;
        }

        .grand-total-value {
            color: #fff !important;
        }

        .signature-block {
            border-top: 2px solid #000 !important;
            margin-top: 30px !important;
            padding-top: 20px !important;
        }

        .signature-block .right .line {
            border-top: 1px solid #000 !important;
        }

        .signature-block .right .role {
            color: #555 !important;
        }

        .signature-block .right .name {
            color: #000 !important;
        }
        .footer {
            display: none !important;
        }

        /* Configuration de la page */
        @page {
            size: A4 portrait;
            margin: 12mm 10mm 10mm 10mm;
        }

        /* Éviter les veuves et orphelins */
        p, h1, h2, h3, h4, h5 {
            orphans: 3 !important;
            widows: 3 !important;
        }

        /* Forcer les sauts de page */
        .page-break {
            page-break-before: always !important;
            break-before: page !important;
        }
    }
</style>

<div class="midde_cont">
    <div class="container-fluid px-0">

        <div class="page-header no-print">
            <div>
                <h1><i class="fa fa-check-square-o" style="color:var(--accent);margin-right:10px;"></i>Liste
                    d'éligibilité</h1>
                <span>Élèves ayant payé au moins le pourcentage requis</span>
            </div>
            <?php if ($percent): ?>
                <button class="btn-pro btn-print" onclick="window.print()">
                    <i class="fa fa-print"></i> Imprimer
                </button>
            <?php endif; ?>
        </div>

        <?php include_once("alerts.php"); ?>

        <!-- Filtre -->
        <div class="filter-card no-print">
            <form method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <label class="field-label">Pourcentage minimum (%)</label>
                        <input type="number" name="percent" class="field-control" placeholder="Ex: 60"
                            value="<?= htmlspecialchars($percent ?? '') ?>" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end pb-1">
                        <button type="submit" class="btn-filter"><i class="fa fa-search"></i> Afficher</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($percent): ?>
            <div class="report-card" id="printArea">

                <div class="report-letterhead">
                    <img src="images/logo/logo_black.png" alt="Logo Institut">
                    <div class="report-letterhead-center">
                        <h2>Institut de Goma</h2>
                        <p class="sub">B.P : 64 GOMA - RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                        <div class="title">Liste d'éligibilité financière</div>
                        <p class="meta">Seuil minimum : <?= (int) $percent ?>% &nbsp;|&nbsp; Année scolaire : <?= htmlspecialchars($activeYear['year']) ?> &nbsp;|&nbsp; Date : <?= date('d/m/Y H:i') ?></p>
                    </div>
                    <img src="images/logo/logo_min_edu_nc.png" alt="Logo Ministère">
                </div>

                <div class="report-body">
                    <?php if (!empty($students)): ?>
                        <?php
                        $generalTotal = 0;
                        $classTotal = 0;
                        $currentClass = "";
                        $openGroup = false;
                        $num = 1;
                        
                        foreach ($students as $index => $row):
                            $classGroup = $row['class'] . ' ' . $row['options'];
                            
                            if ($currentClass != $classGroup):
                                if ($openGroup):
                                    ?>
                                    </tbody>
                                    </table>
                                    <div style="text-align:right;font-weight:700;padding:8px 14px;background:#f8f9fc;border-bottom:2px solid var(--accent);">
                                        Sous-total : <span style="color:var(--navy);"><?= $classTotal ?> élève(s)</span>
                                    </div>
                                </div>
                                <?php
                                $classTotal = 0;
                                $num = 1;
                                endif;
                                
                                $currentClass = $classGroup;
                                $openGroup = true;
                                ?>
                            <div class="class-group">
                                <div class="class-group-title">
                                    <h5><i class="fa fa-graduation-cap" style="margin-right:8px;"></i> <?= htmlspecialchars($currentClass) ?></h5>
                                    <span class="badge" id="count-<?= $index ?>"></span>
                                </div>
                                <table class="report-table">
                                    <thead>
                                        <tr>
                                            <th style="width:50px;text-align:center;">N°</th>
                                            <th style="width:150px;">Matricule</th>
                                            <th>Nom complet</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php endif; ?>
                                    <tr>
                                        <td style="text-align:center;"><?= $num++ ?></td>
                                        <td><?= htmlspecialchars($row['matricule']) ?></td>
                                        <td><?= htmlspecialchars(trim($row['fname'] . ' ' . $row['lname'] . ' ' . $row['sname'])) ?></td>
                                    </tr>
                                    <?php
                                    $classTotal++;
                                    $generalTotal++;
                        endforeach;
                        
                        if ($openGroup):
                            ?>
                                </tbody>
                                </table>
                                <div style="text-align:right;font-weight:700;padding:8px 14px;background:#f8f9fc;border-bottom:2px solid var(--accent);">
                                    Sous-total : <span style="color:var(--navy);"><?= $classTotal ?> élève(s)</span>
                                </div>
                            </div>
                        <?php endif; ?>

                    <div class="grand-total">
                        <span class="grand-total-label"><i class="fa fa-users" style="margin-right:10px;"></i> Total général des élèves éligibles</span>
                        <span class="grand-total-value"><?= $generalTotal ?> élève(s)</span>
                    </div>

                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-frown-o"></i>
                        <h4 style="margin-bottom:0;">Aucun élève éligible</h4>
                        <p style="font-size:13px;color:var(--muted);">Aucun élève n'a atteint le seuil de <?= (int) $percent ?>%</p>
                    </div>
                <?php endif; ?>

                <div class="signature-block">
                    <div class="left">
                        <strong>Référence :</strong> ELIG-<?= date('Ymd') ?>-<?= (int) $percent ?>%<br>
                        <span style="font-size:11px;color:var(--muted);">Document généré automatiquement</span>
                    </div>
                    <div class="right">
                        <div class="line"></div>
                        <div class="role">Le Comptable Principal</div>
                        <div class="name"><?= htmlspecialchars($_SESSION['fname'] . ' ' . $_SESSION['lname'] . ' ' . $_SESSION['sname']) ?></div>
                        <div style="font-size:11px;color:var(--muted);margin-top:2px;">Fait à Goma, le <?= date('d/m/Y') ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
</div>
<?php include_once("footer.php"); ?>