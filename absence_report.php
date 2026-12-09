<?php
session_start();
require_once("permission.php");
protectPage(['DD', 'DE', 'Prefet', 'Admin']);
require_once("session_check.php");

require_once("config.php");
include_once("head.php");
include_once("nav.php");

$classObj      = new classes();
$attendanceObj = new Attendance();
$yearObj       = new schoolyear();
$activeYear    = $yearObj->getActiveYear();

$classes    = $classObj->getClassesWithOption();

// Filtres GET
$class_id   = $_GET['class_id']   ?? '';
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('monday this week'));
$end_date   = $_GET['end_date']   ?? date('Y-m-d');
$min_abs    = (int)($_GET['min_abs'] ?? 1); // nb minimum d'absences à afficher

// Jours ouvrables entre les deux dates (sans dimanche)
function getSchoolDays($start, $end) {
    $days = []; $cur = strtotime($start); $e = strtotime($end);
    while ($cur <= $e) {
        if (date('N',$cur) != 7) $days[] = date('Y-m-d',$cur);
        $cur = strtotime('+1 day', $cur);
    }
    return $days;
}

$days      = [];
$absents   = [];   // élèves avec leurs absences
$presents  = [];   // élèves avec 0 absence sur la période
$stats     = [];

if ($class_id && $start_date && $end_date) {
    $days = getSchoolDays($start_date, $end_date);
    $nb_days = count($days);

    // Récupérer toutes les présences de la période
    $data = $attendanceObj->getAttendanceByPeriod($class_id, $start_date, $end_date);

    // Construire le tableau [student_id => présences]
    $map = [];
    foreach ($data as $row) {
        $sid = $row['student_id'];
        if (!isset($map[$sid])) {
            $map[$sid] = [
                'matricule' => $row['matricule'],
                'name'      => $row['fname'].' '.$row['lname'].' '.($row['sname']??''),
                'fname'     => $row['fname'],
                'lname'     => $row['lname'],
                'present_days' => [],
            ];
        }
        if ($row['attendance_date']) {
            $map[$sid]['present_days'][$row['attendance_date']] = true;
        }
    }

    // Calculer absences
    foreach ($map as $sid => $s) {
        $nb_present = count($s['present_days']);
        $nb_absent  = $nb_days - $nb_present;
        $pct_present= $nb_days > 0 ? round($nb_present/$nb_days*100, 1) : 0;

        $entry = [
            'matricule'   => $s['matricule'],
            'name'        => trim($s['name']),
            'nb_present'  => $nb_present,
            'nb_absent'   => $nb_absent,
            'nb_days'     => $nb_days,
            'pct_present' => $pct_present,
            'absent_days' => [],
        ];

        // Lister les jours d'absence
        foreach ($days as $d) {
            if (!isset($s['present_days'][$d])) {
                $entry['absent_days'][] = $d;
            }
        }

        if ($nb_absent >= $min_abs) {
            $absents[$sid] = $entry;
        } else {
            $presents[$sid] = $entry;
        }
    }

    // Trier par nombre d'absences décroissant
    uasort($absents, fn($a,$b) => $b['nb_absent'] <=> $a['nb_absent']);

    // Statistiques globales
    $all = array_merge($absents, $presents);
    $stats = [
        'total_eleves'    => count($all),
        'nb_jours'        => $nb_days,
        'total_absents'   => count($absents),
        'total_presents'  => count($presents),
        'moy_abs'         => count($all)>0 ? round(array_sum(array_column($all,'nb_absent'))/count($all),1) : 0,
        'moy_pres'        => count($all)>0 ? round(array_sum(array_column($all,'nb_present'))/count($all),1) : 0,
    ];
}

// Classe sélectionnée (label)
$class_label = '';
$option_label= '';
foreach ($classes as $c) {
    if ($c['id'] == $class_id) {
        $class_label  = $c['class'];
        $option_label = $c['options'] ?? '';
    }
}

$joursFr = ['Monday'=>'Lun','Tuesday'=>'Mar','Wednesday'=>'Mer',
            'Thursday'=>'Jeu','Friday'=>'Ven','Saturday'=>'Sam'];
?>

<div class="midde_cont">
<div class="container-fluid">

    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2><i class="fa fa-user-times"></i> Rapport d'Absences</h2>
            </div>
        </div>
    </div>

    <!-- FILTRES -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <form method="GET" class="row">
                        <div class="col-md-3">
                            <label>Classe</label>
                            <select name="class_id" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"
                                        <?= $class_id==$c['id']?'selected':'' ?>>
                                        <?= htmlspecialchars($c['class'].' - '.($c['options']??'')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Date début</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="<?= htmlspecialchars($start_date) ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label>Date fin</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="<?= htmlspecialchars($end_date) ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label>Min. absences</label>
                            <input type="number" name="min_abs" class="form-control"
                                   value="<?= $min_abs ?>" min="1">
                            <small class="text-muted">Afficher si ≥ N absences</small>
                        </div>
                        <div class="col-md-3 mt-4">
                            <button class="btn btn-primary" style="border-radius:0;">
                                <i class="fa fa-search"></i> Afficher
                            </button>
                            <a href="absence_report.php" class="btn btn-secondary" style="border-radius:0;">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($stats)): ?>

    <!-- STATISTIQUES CARDS -->
    <div class="row mb-3 no-print">
        <div class="col-md-3">
            <div class="white_shd full" style="padding:18px; border-left:4px solid #e74a3b;">
                <div style="font-size:28px;font-weight:bold;color:#e74a3b;"><?= $stats['total_absents'] ?></div>
                <div style="font-size:13px;color:#888;">Élèves avec absences (≥<?= $min_abs ?>)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white_shd full" style="padding:18px; border-left:4px solid #1cc88a;">
                <div style="font-size:28px;font-weight:bold;color:#1cc88a;"><?= $stats['total_presents'] ?></div>
                <div style="font-size:13px;color:#888;">Élèves sans absence (< <?= $min_abs ?>)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white_shd full" style="padding:18px; border-left:4px solid #f6c23e;">
                <div style="font-size:28px;font-weight:bold;color:#f6c23e;"><?= $stats['moy_abs'] ?></div>
                <div style="font-size:13px;color:#888;">Moy. absences / élève</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="white_shd full" style="padding:18px; border-left:4px solid #4e73df;">
                <div style="font-size:28px;font-weight:bold;color:#4e73df;"><?= $stats['nb_jours'] ?></div>
                <div style="font-size:13px;color:#888;">Jours scolaires ouvrables</div>
            </div>
        </div>
    </div>

    <!-- BOUTONS ACTIONS -->
    <div class="row mb-2 no-print">
        <div class="col-md-12 text-right">
            <button onclick="imprimerRapport()" class="btn btn-success" style="border-radius:0;">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    <!-- TABLEAU ABSENCES -->
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="table_section padding_infor_info" id="printArea">

                    <!-- EN-TÊTE OFFICIELLE -->
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <div><img src="images/logo/logo_black.png" width="130"></div>
                        <div style="text-align:center;">
                            <h3 style="margin:0;font-size:14px;">INSTITUT DE GOMA</h3>
                            <div style="font-size:12px;text-transform:uppercase;">B.P 64 GOMA</div>
                            <div style="font-size:13px;font-weight:bold;margin-top:4px;">
                                RAPPORT DES ABSENCES
                            </div>
                            <div style="font-size:11px;">
                                Classe : <?= htmlspecialchars($class_label.' - '.$option_label) ?> |
                                Année : <?= htmlspecialchars($activeYear['year']) ?>
                            </div>
                            <div style="font-size:11px;">
                                Période : <?= date('d/m/Y',strtotime($start_date)) ?>
                                au <?= date('d/m/Y',strtotime($end_date)) ?>
                                (<?= $stats['nb_jours'] ?> jours scolaires)
                            </div>
                            <div style="font-size:10px;color:#666;">
                                Imprimé le <?= date('d/m/Y H:i') ?>
                            </div>
                        </div>
                        <div><img src="images/logo/logo_min_edu_nc.png" width="130"></div>
                    </div>
                    <hr>

                    <?php if (empty($absents)): ?>
                        <div class="alert alert-success">
                            <i class="fa fa-check"></i>
                            Aucun élève avec <?= $min_abs ?> absence(s) ou plus sur cette période. 🎉
                        </div>
                    <?php else: ?>

                    <!-- RÉSUMÉ STATS sous l'en-tête (pour l'impression) -->
                    <div style="display:flex;gap:20px;margin-bottom:10px;font-size:12px;">
                        <span><strong><?= $stats['total_eleves'] ?></strong> élèves au total</span>
                        <span style="color:#e74a3b;"><strong><?= $stats['total_absents'] ?></strong> avec ≥<?= $min_abs ?> absence(s)</span>
                        <span style="color:#1cc88a;"><strong><?= $stats['total_presents'] ?></strong> sans absence</span>
                        <span><strong><?= $stats['moy_abs'] ?></strong> abs. en moyenne</span>
                    </div>

                    <div class="table-responsive">
                        <table id="absenceTable" class="table table-bordered" style="font-size:13px;">
                            <thead>
                                <tr style="background:#1a1a2e;color:#fff;">
                                    <th style="width:30px;">#</th>
                                    <th>Matricule</th>
                                    <th>Nom complet</th>
                                    <th class="text-center">Présences</th>
                                    <th class="text-center">
                                        <span style="color:#e74a3b;">Absences</span>
                                    </th>
                                    <th class="text-center">Sur</th>
                                    <th class="text-center">% Présence</th>
                                    <th class="no-print">Jours d'absence</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $rank = 1; foreach ($absents as $sid => $s):
                                    // Couleur selon sévérité
                                    $pct = $s['pct_present'];
                                    if ($pct >= 80)      $rowStyle = '';
                                    elseif ($pct >= 60)  $rowStyle = 'background:#fff9e6;';
                                    elseif ($pct >= 40)  $rowStyle = 'background:#fff0e6;';
                                    else                 $rowStyle = 'background:#fff0f0;';

                                    $pctColor = $pct >= 80 ? '#1cc88a' : ($pct >= 60 ? '#f6c23e' : '#e74a3b');
                                ?>
                                <tr style="<?= $rowStyle ?>">
                                    <td class="text-center text-muted" style="font-size:11px;"><?= $rank++ ?></td>
                                    <td><code><?= htmlspecialchars($s['matricule']) ?></code></td>
                                    <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                    <td class="text-center">
                                        <span style="color:#1cc88a;font-weight:bold;"><?= $s['nb_present'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span style="background:#e74a3b;color:#fff;border-radius:12px;
                                            padding:2px 10px;font-weight:bold;font-size:13px;">
                                            <?= $s['nb_absent'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center text-muted"><?= $s['nb_days'] ?></td>
                                    <td class="text-center">
                                        <div style="display:flex;align-items:center;gap:6px;">
                                            <div style="flex:1;background:#eee;border-radius:4px;height:8px;overflow:hidden;">
                                                <div style="width:<?= $pct ?>%;background:<?= $pctColor ?>;height:100%;border-radius:4px;"></div>
                                            </div>
                                            <span style="color:<?= $pctColor ?>;font-weight:bold;font-size:12px;white-space:nowrap;">
                                                <?= $pct ?>%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="no-print" style="font-size:11px;color:#888;">
                                        <?php foreach ($s['absent_days'] as $d):
                                            $dn = date('l',strtotime($d));
                                            $dFr = $joursFr[$dn] ?? $dn;
                                        ?>
                                        <span style="background:#fce8e8;color:#c0392b;border-radius:4px;
                                            padding:1px 5px;margin:1px;display:inline-block;font-size:10px;">
                                            <?= $dFr ?> <?= date('d/m',strtotime($d)) ?>
                                        </span>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr style="background:#f8f9fa;font-weight:bold;">
                                    <td colspan="3" class="text-right">TOTAUX / MOYENNES</td>
                                    <td class="text-center" style="color:#1cc88a;"><?= $stats['moy_pres'] ?> moy.</td>
                                    <td class="text-center" style="color:#e74a3b;"><?= $stats['moy_abs'] ?> moy.</td>
                                    <td class="text-center"><?= $stats['nb_jours'] ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <?php endif; ?>

                    <!-- SIGNATURE -->
                    <div style="margin-top:40px;text-align:right;">
                        Fait à Goma, le <?= date('d/m/Y') ?><br><br>
                        Le Directeur de Discipline<br><br><br><br>
                        <strong><?= htmlspecialchars($_SESSION['fname'].' '.$_SESSION['lname'].' '.$_SESSION['sname']) ?></strong>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>

</div>
</div>
<style>
@media print {

    .no-print,
    .no-print *,
    button,
    .btn,
    a.btn,
    select,
    .dataTables_length,
    .dataTables_filter,
    .dataTables_info,
    .dataTables_paginate,
    .dt-buttons {
        display:none !important;
    }

    body * {
        visibility:hidden;
    }

    #printArea,
    #printArea * {
        visibility:visible;
    }

    #printArea {
        position:absolute;
        left:0;
        top:0;
        width:100%;
    }

    .white_shd {
        box-shadow:none !important;
    }

}

/* Barre de progression */
@media print {

    td div[style*="flex"] {
        display:block !important;
    }

    td div[style*="flex"] > div:first-child {
        display:none !important;
    }

}
</style>

<script>
$(document).ready(function() {

    if ($('#absenceTable').length) {

        $('#absenceTable').DataTable({
            order: [[4, "desc"]],
            pageLength: 50,

            // Cache le select "Afficher 10,25,50..."
            lengthChange: false,
             searching: false,

            columnDefs: [
                {
                    orderable: false,
                    targets: [7]
                }
            ],

            language: {
                search: "Rechercher :",
                info: "_START_ à _END_ sur _TOTAL_ élèves",
                paginate: {
                    next: "Suivant",
                    previous: "Précédent"
                }
            }
        });

    }

});

function imprimerRapport() {

    let contenu = document.getElementById('printArea').innerHTML;

    let fenetre = window.open('', '_blank');

    fenetre.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Rapport des Absences</title>

            <style>

                body{
                    font-family: Arial, sans-serif;
                    margin:8mm;
                    font-size:11px;
                }

                table{
                    width:100%;
                    border-collapse:collapse;
                    font-size:10px;
                }

                th,td{
                    border:1px solid #000;
                    padding:4px;
                }

                th{
                    background:#1a1a2e !important;
                    color:#fff !important;
                    text-align:center;
                }

                td{
                    text-align:center;
                }

                td:nth-child(3){
                    text-align:left;
                }

                img{
                    max-width:120px;
                    height:auto;
                }

                /* Cache tous les boutons */
                button,
                .btn,
                a.btn,
                input[type=button],
                input[type=submit]{
                    display:none !important;
                }

                /* Cache tous les contrôles DataTables */
                .dataTables_wrapper .dataTables_length,
                .dataTables_wrapper .dataTables_filter,
                .dataTables_wrapper .dataTables_info,
                .dataTables_wrapper .dataTables_paginate,
                .dataTables_length,
                .dataTables_filter,
                .dataTables_info,
                .dataTables_paginate,
                .dt-buttons,
                select{
                    display:none !important;
                }

                .no-print{
                    display:none !important;
                }

                @page{
                    size:A4 portrait;
                    margin:8mm;
                }

            </style>
        </head>

        <body>
            ${contenu}
        </body>

        </html>
    `);

    fenetre.document.close();

    setTimeout(function() {
        fenetre.focus();
        fenetre.print();
        fenetre.close();
    }, 800);
}
</script>

<?php include_once("footer.php"); ?>
