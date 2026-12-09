<?php
if (isset($_POST['submit'])) {
    require_once("config.php");
    $sc = new motifs();
    $sc->setname($_POST['name']);
    $sc->setdescription($_POST['description']);
    if ($sc->checkname($_POST['name'])) {
        header("Location: motif?error= Ce Motif existe déjà dans notre base des données");
        exit();
    } else {
        $sc->insertData();
        header("Location: motif?msg= Motif enregistré avec succès !");
        exit();
    }
} elseif (isset($_GET['id']) && $_GET['req']) {
    require_once("config.php");
    $sc = new motifs();
    $id = $_GET['id'];
    if ($_GET['req'] === "desactivate") {
        $sc->toggleMotif($id, 0);
        header("Location: motif?msg=Motif désactivé avec succès !");
        exit;
    } elseif ($_GET['req'] === "activate") {
        $sc->toggleMotif($id, 1);
        header("Location: motif?msg=Motif activé avec succès !");
        exit;
    } else {
        header("Location: motif?error=Requête invalide");
        exit;
    }

} else {
    // Redirige vers la liste avec paramètre pour erreur
    header("Location: motif?error=Requête invalide");
    exit;
}

