<?php
require_once('config.php');

// ──────────────────────────────────────────────────────────────
// Récupération des paramètres
// ──────────────────────────────────────────────────────────────
$ref = $_GET['reference'] ?? null;
$student_id = $_GET['student_id'] ?? null;

if (!$ref) {
    die("Aucune référence sélectionnée !");
}

// Connexion directe
$pdo = new PDO(
    DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME,
    DB_USER,
    DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

// ──────────────────────────────────────────────────────────────
// Requête : tous les paiements de la référence
// ──────────────────────────────────────────────────────────────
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

if (empty($payments)) {
    die("Aucun paiement trouvé pour cette référence !");
}

// ──────────────────────────────────────────────────────────────
// Données communes
// ──────────────────────────────────────────────────────────────
$first = $payments[0];
$student_id = $first['student_id'];
$reference = $first['reference'];
$total = array_sum(array_column($payments, 'p_amount'));
$nb_motifs = count($payments);

// Numéro de reçu groupé
$receipt_num = "DUP-" . date('Ymd') . "-" . str_pad(rand(1, 9999), 4, "0", STR_PAD_LEFT);

// ──────────────────────────────────────────────────────────────
// QR Code
// ──────────────────────────────────────────────────────────────
require_once 'vendor/autoload.php';
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

$qrData = "INSTIGO-PAIEMENT|" . $reference . "|" . $receipt_num . "|" .
    htmlspecialchars(strtoupper($first['fname']) . ' ' . strtoupper($first['lname']) . ' ' . ($first['sname'] ?? '')) .
    "| TOTAL: " . number_format($total, 4) . "$ | " . date('d/m/Y H:i', strtotime($first['payment_date']));

try {
    $builder = new Builder();
    $result = $builder->build(
        writer: new PngWriter(),
        data: $qrData,
        size: 100,
        margin: 3
    );
    $qrImage = $result->getDataUri();
} catch (Exception $e) {
    $qrImage = '';
}

// ──────────────────────────────────────────────────────────────
// Nom de l'école depuis la config
// ──────────────────────────────────────────────────────────────
$schoolName = defined('SCHOOL_NAME') ? SCHOOL_NAME : 'INSTITUT DE GOMA';
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu Groupé - <?= htmlspecialchars($reference) ?></title>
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

        .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }

        .qr-area {
            width: 35%;
            text-align: center;
        }

        .qr-area img {
            width: 70px;
            height: 70px;
        }

        .cashier-area {
            width: 60%;
            text-align: left;
            padding-left: 10px;
        }

        .cashier-area .label {
            font-size: 10px;
            color: #555;
            margin-bottom: 3px;
        }

        .cashier-area .name {
            font-size: 12px;
            font-weight: bold;
        }

        .cashier-area .role {
            font-size: 10px;
            color: #666;
            margin-top: 2px;
        }
    </style>
</head>

<body>
    <div class="receipt-wrapper">

        <!-- ── REÇU ── -->
        <div class="receipt" id="receiptContent">

            <!-- EN-TÊTE -->
            <div class="logo-area">
                <img src="images/logo/logo_black.png" alt="Logo">
            </div>
            <div class="center">
                <div class="school-name"><?= htmlspecialchars($schoolName) ?></div>
                <div class="small">B.P 64 GOMA — Nord-Kivu</div>
            </div>
            <hr class="solid">

            <div class="center">
                <div class="receipt-title">REÇU DUPLICATA</div>
            </div>
            <hr class="dash">

            <!-- INFOS REÇU -->
            <div class="info-line">
                <span class="info-label">N° Reçu :</span>
                <span class="info-value"><?= htmlspecialchars($receipt_num) ?></span>
            </div>
            <div class="info-line">
                <span class="info-label">Référence :</span>
                <span class="info-value" style="color:#1a2744;"><?= htmlspecialchars($reference) ?></span>
            </div>
            <div class="info-line">
                <span class="info-label">Date :</span>
                <span class="info-value"><?= date('d/m/Y H:i', strtotime($first['payment_date'])) ?></span>
            </div>
            <hr class="dash">

            <!-- INFOS ÉLÈVE -->
            <div class="info-line">
                <span class="info-label">Élève :</span>
                <span class="info-value" style="font-size:11px;">
                    <?= htmlspecialchars(strtoupper($first['fname']) . ' ' . strtoupper($first['lname']) . ' ' . ($first['sname'] ?? '')) ?>
                </span>
            </div>
            <div class="info-line">
                <span class="info-label">Matricule :</span>
                <span class="info-value"><?= htmlspecialchars($first['matricule']) ?></span>
            </div>
            <div class="info-line">
                <span class="info-label">Classe :</span>
                <span
                    class="info-value"><?= htmlspecialchars(($first['class'] ?? '') . ' ' . ($first['options'] ?? '')) ?></span>
            </div>
            <hr class="dash">

            <!-- TABLEAU DES MOTIFS -->
            <div class="bold small mb4">
                <i class="fa fa-list" style="margin-right:3px;"></i>
                Détail des paiements :
            </div>
            <table class="motifs-table">
                <thead>
                    
                    <tr>
                        <?php /*
                        <th style="width:55%;">Motif</th>
                        <th style="text-align:right;">Montant</th>
                        */?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $i => $pay): ?>
                        <tr>
                            <td><?= htmlspecialchars($pay['motif_name'] ?: 'Frais ' . ($i + 1)) ?></td>
                            <td>$<?= number_format($pay['p_amount'], 4) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td><strong>TOTAL PAYÉ</strong></td>
                        <td><strong>$<?= number_format($total, 4) ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <hr class="dash">

            <div class="footer-row">
                <?php /*
                <div class="qr-area">
                    <?php if ($qrImage): ?>
                        <img src="<?= $qrImage ?>" alt="QR Code">
                    <?php endif; ?>
                </div>
                */?>
                <div class="cashier-area" style="display:flex; gap:5px; justify-content:cente;text-align:lefts;width:100%;">
                    <div class="label">Comptable: </div>

                    <div class="name">
                        <?= htmlspecialchars(
                            trim(
                                ($first['cashier_sname'] ?? '') . ' ' .
                                ($first['cashier_lname'] ?? '')
                            )
                        ) ?>
                    </div>
                </div>

            </div>

            <hr class="dash">

            <!-- PIED -->
            <div class="footer-msg">
                <div class="mt4">NB: Ce reçu Duplicata est imprimé à la perte de l'original.</div>
                <div>Conservez-le jalousement.</div>
            </div>

        </div>
    </div>

    <script>
        // ── IMPRESSION AUTOMATIQUE AU CHARGEMENT ──
        document.addEventListener('DOMContentLoaded', function () {
            // Petit délai pour que la page se charge complètement
            setTimeout(function () {
                window.print();
            }, 500);
        });

        // ── REDIRECTION APRÈS IMPRESSION ──
        let printAttempted = false;

        window.onbeforeprint = function () {
            printAttempted = true;
        };

        window.onafterprint = function () {
            <?php if ($student_id): ?>
                setTimeout(function () {
                    window.location.replace(
                        "student_account?id=<?= $student_id ?>&msg=imprimé avec succès"
                    );
                }, 1500);
            <?php endif; ?>
        };

        // ── SI L'UTILISATEUR ANNULE L'IMPRESSION ──
        // Rediriger quand même après un certain temps
        setTimeout(function () {
            <?php if ($student_id): ?>
                if (!printAttempted) {
                    window.location.replace(
                        "student_account?id=<?= $student_id ?>&msg=Impression annulée"
                    );
                }
            <?php endif; ?>
        }, 10000);
    </script>

</body>

</html>