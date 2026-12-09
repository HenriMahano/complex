<?php
session_start();
require_once("config.php");

if (!isset($_POST['pay'])) {
    header("Location: search?error=Requête invalide");
    exit();
}

// -------------------------------------------------------
// Validation de base
// -------------------------------------------------------
$student_id = (int)($_POST['student_id'] ?? 0);
$fees_ids   = $_POST['fees_ids']  ?? [];   // tableau de fees_id cochés
$amounts    = $_POST['amounts']   ?? [];   // [fees_id => montant]

if (!$student_id || empty($fees_ids) || empty($amounts)) {
    header("Location: search?error=Sélectionnez au moins un motif et entrez un montant.");
    exit();
}

// -------------------------------------------------------
// Données communes à tous les paiements de la transaction
// -------------------------------------------------------
$paymentObj = new payment();
$yearObj    = new schoolyear();
$year       = $yearObj->getActiveYear();
$year_id    = $year['id'];
$cashier_id = $_SESSION['id'];

// Référence unique pour toute la transaction
$reference  = "PAY-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -6));

// -------------------------------------------------------
// Insérer une ligne payment_tb par motif sélectionné
// -------------------------------------------------------
$inserted_ids = [];
$errors       = 0;

foreach ($fees_ids as $fees_id) {
    $fees_id  = (int)$fees_id;
    $p_amount = isset($amounts[$fees_id]) ? (float)$amounts[$fees_id] : 0;

    if ($p_amount <= 0) continue; // ignorer si montant nul

    $id = $paymentObj->insertFeesPay(
        $student_id,
        $fees_id,
        $cashier_id,
        $p_amount,
        $reference,
        $year_id
    );

    if ($id) {
        $inserted_ids[] = $id;
    } else {
        $errors++;
    }
}

if (empty($inserted_ids)) {
    header("Location: search?error=Erreur lors de l'enregistrement du paiement.");
    exit();
}

// Rediriger vers le reçu groupé (on passe la référence)
header("Location: receipt.php?ref=" . urlencode($reference) . "&student_id=" . $student_id);
exit();
