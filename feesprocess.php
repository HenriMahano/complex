<?php
require_once("config.php");

$feesObj = new schoolfees();

if (isset($_POST['add_fees'])) {

    $scopeMode = $_POST['scope_mode'] ?? 'options';
    $optionIds = array_filter($_POST['option_id'] ?? [], fn($v) => $v !== '' && $v !== null);
    $classIds  = array_filter($_POST['class_id'] ?? [], fn($v) => $v !== '' && $v !== null);
    $selection = $scopeMode === 'classes' ? $classIds : $optionIds;

    if (empty($selection)) {
        header("Location: fees?error=Sélectionner au moins une option ou une classe !");
        exit();
    }

    $yearObj = new schoolyear();
    $years = $yearObj->getActiveYear();
    $year_id = $years['id'];
    $motif_id = $_POST['motif_id'];
    $amount = $_POST['amount'];

    $added = 0;
    $skipped = 0;

    foreach ($selection as $val) {
        $option_id = $scopeMode === 'options' ? $val : NULL;
        $class_id  = $scopeMode === 'classes' ? $val : NULL;

        if ($feesObj->checkfees($motif_id, $option_id, $class_id, $year_id)) {
            $skipped++;
            continue;
        }

        $feesObj->insertFees($year_id, $motif_id, $option_id, $class_id, $amount);
        $added++;
    }

    if ($added === 0) {
        header("Location: fees?error=Ces frais existent déjà pour toutes les sélections !");
        exit();
    }

    $msg = $added . " frais ajouté(s)";
    if ($skipped > 0) $msg .= " (" . $skipped . " déjà existant(s) ignoré(s))";
    header("Location: fees?msg=" . urlencode($msg));
    exit();

}
if (isset($_GET['id']) && isset($_GET['req']) && in_array($_GET['req'], ['activate', 'desactivate'])) {
    require_once("config.php");
    $sc = new schoolfees();
    $id = $_GET['id'];
    if ($_GET['req'] === "desactivate") {
        $sc->toggleFees($id, 0);
        header("Location: fees?msg=Frais désactivé avec succès !");
        exit;
    } elseif ($_GET['req'] === "activate") {
        $sc->toggleFees($id, 1);
        header("Location: fees?msg=Frais activé avec succès !");
        exit;
    } else {
        header("Location: fees?error=Requête invalide");
        exit;
    }
}elseif (isset($_POST['update_fees'])) {

    $id = $_POST['id'];
    $year_id = $_POST['year_id'];
    $motif_id = $_POST['motif_id'];
    $option_id = $_POST['option_id'] ?: NULL;
    $class_id = $_POST['class_id'] ?: NULL;
    $amount = $_POST['amount'];
    if ($feesObj->checkfees($motif_id, $option_id, $class_id, $year_id)) {
        header("Location: fees?error= Ces frais existent déjà pour cette année scolaire !");
        exit();
    } else {
        $feesObj->updateFees(  $id,$motif_id, $option_id, $class_id, $amount);
        header("Location: fees?msg=Frais modifié");
        exit();
    }

}elseif (isset($_GET['id']) && isset($_GET['req']) && $_GET['req'] === "delete") {
    require_once("config.php");
    $record = new schoolfees();
    if ($_GET['req'] == "delete") {
        $record->setId($_GET['id']);
        $record->deletefees();
        header("Location: fees?msg= Frais supprimés avec succès !");
        exit();


    }
}else {
    // Redirige vers la liste avec paramètre pour erreur
    header("Location: fees?error=Requête invalide");
    exit;
}