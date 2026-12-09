<?php
if (isset($_POST['submit'])) {
    require_once ("config.php");
    $sc = new option();
    $sc->setoptions($_POST['options']);
    $sc->setcode($_POST['code']);
    if ($sc->checkoption($_POST['options'])) {
        header("Location: option?error= Cette Option existe déjà dans notre base des données");
        exit();
    } else {
        $sc->insertData();
        header("Location: option?msg= Option enregistrée avec succès !");
        exit();
    }
}
 elseif (isset($_GET['id']) && $_GET['req']) {
    require_once("config.php");
    $sc = new option();
    $id = $_GET['id'];
    if ($_GET['req'] === "desactivate") {
        $sc->toggleOption($id, 0);
        header("Location: option?msg=Option désactivée avec succès !");
        exit;
    } elseif ($_GET['req'] === "activate") {
        $sc->toggleOption($id, 1);
        header("Location: option?msg=Option activée avec succès !");
        exit;
    } else {
        header("Location: option?error=Requête invalide");
        exit;
    }
 }
else
 {
    // Redirige vers la liste avec paramètre pour erreur
    header("Location: option?error=Requête invalide");
    exit;
}


if (isset($_GET['id']) && isset($_GET['req'])) {
    require_once ("config.php");
    $record = new option();
    if ($_GET['req'] == "delete") {
        $record->setId($_GET['id']);
        $record->delete();
        header("Location: option?msg= Option supprimée avec succès !");
        exit();

           
    }
}
