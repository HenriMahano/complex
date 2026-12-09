<?php
require_once('config.php');

// -------------------------------------------------------
// Récupération des paramètres
// Nouveau : par référence (multi-motifs)
// Ancien  : par id (compatibilité)
// -------------------------------------------------------
$ref = $_GET['ref'] ?? null;
$id = $_GET['id'] ?? null;
$student_id = $_GET['student_id'] ?? null;

if (!$ref && !$id) {
    die("Aucun paiement sélectionné !");
}

// Connexion directe pour requête flexible
$pdo = new PDO(
    DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME,
    DB_USER,
    DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

// -------------------------------------------------------
// Requête : tous les paiements de la référence OU un seul par id
// -------------------------------------------------------
if ($ref) {
    $stmt = $pdo->prepare("
        SELECT
    p.id AS payment_id,
    p.reference,
    p.p_amount,
    p.payment_date,
    p.student_id,

    s.fname,
    s.lname,
    s.sname,
    s.matricule,

    c.class,
    o.options,

    pm.name AS fee_name,
    pm.name AS motif_name,

    u.user_fname AS cashier_fname,
    u.user_lname AS cashier_lname,
    u.user_sname AS cashier_sname,
    u.fonction AS cashier_role

FROM payment_tb p

JOIN student_tb s
    ON s.id = p.student_id

JOIN student_enrollment_tb se
    ON se.student_id = s.id
    AND se.status = 'active'

JOIN year_tb y
    ON y.id = se.year_id
    AND y.active = 1

LEFT JOIN class_tb c
    ON c.id = se.class_id

LEFT JOIN option_tb o
    ON o.id = c.option_id

LEFT JOIN school_fees_tb f
    ON f.id = p.fees_id

LEFT JOIN payment_motifs_tb pm
    ON pm.id = f.motif_id

LEFT JOIN user_tb u
    ON u.id = p.cashier_id

WHERE p.reference = :ref

ORDER BY p.id ASC
    ");
    $stmt->execute([':ref' => $ref]);
    $payments = $stmt->fetchAll();
} else {
    // Compatibilité ancienne version : un seul paiement par id
    $stmt = $pdo->prepare("
        SELECT
            p.id            AS payment_id,
            p.reference,
            p.p_amount,
            p.payment_date,
            p.student_id,
            s.fname, s.lname, s.sname,
            s.matricule,
            c.class,
            o.options,
            pm.name          AS fee_name,
            pm.name         AS motif_name,
            u.user_fname    AS cashier_fname,
            u.user_lname    AS cashier_lname,
            u.user_sname    AS cashier_sname,
            u.fonction      AS cashier_role
        FROM payment_tb p
        JOIN student_tb s ON s.id = p.student_id
        LEFT JOIN student_enrollment_tb se
               ON se.student_id = s.id
              AND se.year_id = (SELECT id FROM year_tb WHERE active=1 LIMIT 1)
        LEFT JOIN class_tb c   ON c.id = se.class_id
        LEFT JOIN option_tb o  ON o.id = c.option_id
        LEFT JOIN school_fees_tb f    ON f.id = p.fees_id
        LEFT JOIN payment_motifs_tb pm ON pm.id = f.motif_id
        LEFT JOIN user_tb u    ON u.id = p.cashier_id
        WHERE p.id = :id
        LIMIT 1
    ");
    $stmt->execute([':id' => $id]);
    $payments = $stmt->fetchAll();
}

if (empty($payments)) {
    die("Paiement introuvable !");
}

// -------------------------------------------------------
// Données communes (depuis le premier paiement)
// -------------------------------------------------------
$first = $payments[0];
$student_id = $first['student_id'];
$reference = $first['reference'];
$receipt_num = "RC-" . str_pad($first['payment_id'], 6, "0", STR_PAD_LEFT);
$total = array_sum(array_column($payments, 'p_amount'));
$nb_motifs = count($payments);

require_once 'vendor/autoload.php';
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
$qrData = "INSTIGO-PAIEMENT|" . $reference. "| " . $receipt_num. "| ". htmlspecialchars(strtoupper($first['fname']) . ' ' . strtoupper($first['lname']). ' ' . ($first['sname'].' a payé '  . number_format($total, 2) . "$ le " . date('d/m/Y H:i', strtotime($first['payment_date'])) ?? ''));
$builder = new Builder();
$result = $builder->build(
    writer: new PngWriter(),
    data: $qrData,
    size: 120,
    margin: 5
);

$qrImage = $result->getDataUri();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reçu <?= htmlspecialchars($reference) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .receipt {
            background: #fff;
            width: 80mm;
            min-height: 100mm;
            padding: 10px 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .right {
            text-align: right;
        }

        .small {
            font-size: 10px;
        }

        .mt4 {
            margin-top: 4px;
        }

        .mt8 {
            margin-top: 8px;
        }

        hr.solid {
            border: none;
            border-top: 1px solid #000;
            margin: 6px 0;
        }

        hr.dash {
            border: none;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .logo-area {
            text-align: center;
            margin-bottom: 4px;
        }

        .logo-area img {
            width: 90px;
            height: auto;
        }

        .school-name {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .receipt-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .info-line {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
            font-size: 11px;
        }

        .info-label {
            color: #555;
        }

        /* Tableau motifs */
        .motifs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0;
            font-size: 11px;
        }

        .motifs-table th {
            background: #1a1a2e;
            color: #fff;
            padding: 3px 4px;
            text-align: left;
            font-size: 10px;
        }

        .motifs-table td {
            padding: 3px 4px;
            border-bottom: 1px dotted #ddd;
        }

        .motifs-table td:last-child {
            text-align: right;
        }

        .motifs-table tr:last-child td {
            border-bottom: none;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 13px;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 2px solid #000;
        }

        .footer-msg {
            text-align: center;
            font-size: 10px;
            color: #555;
            margin-top: 6px;
        }

        .signature-area {
            margin-top: 10px;
            font-size: 10px;
        }

        /* IMPRESSION */
        @media print {
            body {
                background: none;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
                width: 80mm;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- EN-TÊTE -->
        <div class="logo-area">
            <img src="images/logo/logo_black.png" alt="Logo">
        </div>
        <div class="center">
            <div class="school-name">INSTITUT DE GOMA</div>
            <div class="small">B.P 64 GOMA — Nord-Kivu</div>
        </div>
        <hr class="solid">
        <div class="center">
            <div class="receipt-title">REÇU DE PAIEMENT</div>
        </div>
        <hr class="dash">

        <!-- INFOS REÇU -->
        <div class="info-line">
            <span class="info-label">N° Reçu :</span>
            <span class="bold"><?= htmlspecialchars($receipt_num) ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Référence :</span>
            <span><?= htmlspecialchars($reference) ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Date :</span>
            <span><?= date('d/m/Y H:i', strtotime($first['payment_date'])) ?></span>
        </div>
        <hr class="dash">
        <!-- INFOS ÉLÈVE -->
        <div class="info-line">
            <span class="info-label">Élève :</span>
            <span class="bold" style="max-width:55mm;text-align:right;">
                <?= htmlspecialchars(strtoupper($first['fname']) . ' ' . strtoupper($first['lname']). ' ' . ($first['sname'] ?? '')) ?>
            </span>
        </div>
        <div class="info-line">
            <span class="info-label">Matricule :</span>
            <span class="bold"><?= htmlspecialchars($first['matricule']) ?></span>
        </div>
        <div class="info-line">
            <span class="info-label">Classe :</span>
            <span><?= htmlspecialchars(($first['class'] ?? '') . '-' . ($first['options'] ?? '')) ?></span>
        </div>
        <hr class="dash">
        <!-- TABLEAU DES MOTIFS -->
        <div class="bold small mt4">
            <?= $nb_motifs ?> motif<?= $nb_motifs > 1 ? 's' : '' ?> de paiement :
        </div>
        <table class="motifs-table">
            <?php /*
            <thead>
                <tr>
                    <th style="width:55%;">Motif</th>
                    <th style="text-align:right;">Montant</th>
                </tr>
            </thead>
            */?>
            <tbody>
                <?php foreach ($payments as $i => $pay): ?>
                    <tr>
                        <td><?= htmlspecialchars($pay['motif_name'] ?: ($pay['fee_name'] ?: 'Frais ' . (($i) + 1))) ?></td>
                        <td>$<?= number_format($pay['p_amount'], 4) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <!-- TOTAL -->
        <div class="total-line">
            <span>TOTAL PAYÉ</span>
            <span>$<?= number_format($total, 4) ?></span>
        </div>
    <hr class="dash">
<div style="display:flex; align-items:center; justify-content:space-between; margin-top:10px;">
    <!-- QR CODE À GAUCHE -->
    <?php /*
    <div style="flex:0 0 75px; text-align:center;">
        <img src="<?= $qrImage ?>" style="width:65px;height:65px;" />
    
        </div>
        */?>
    <!-- INFOS CAISSIER À DROITE -->
    <div style="flex:1; padding-left:10px; font-size:11px;">
 <!-- INFOS CAISSIER -->
        <div style="flex:1; font-size:10px; line-height:1.7;">
            <span style="color:#555; margin-bottom:1px;">Comptable :</span>
            <span style="font-weight:bold; word-break:break-word;">
                <?= htmlspecialchars(
                    trim(
                        ($first['cashier_sname'] ?? '') . ' ' .
                        ($first['cashier_lname'] ?? '')
                    )
                ) ?>
            </span>
        </div>
    </div>
</div>
<hr class="dash">
        <!-- MESSAGE PIED -->
        <div class="footer-msg">
            <div> Merci pour votre paiement</div>
            <div class="mt4">Ce reçu est votre preuve de paiement.</div>
            <div> NB: Conservez-le jalousement.</div>
        </div>

    </div>
    <script>
        window.onload = function () {
            window.print();
            setTimeout(function () {
                window.location.replace(
                    "student_account?id=<?= $student_id ?>&msg=Opération terminée avec succès"
                );
            }, 500);
        };
    </script>
</body>

</html>