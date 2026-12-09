<?php
if (isset($_POST['submit'])) {
    require_once("config.php");
    $motif = new expensemotif();
    $motif->addExpenseMotif($_POST['motif']);
    header("Location: expensesmotif?msg=Motif de dépense enregistré avec succès !");
    exit();
} elseif (isset($_GET['id']) && isset($_GET['req'])) {
    require_once("config.php");
    $motif = new expensemotif();
    $id = $_GET['id'];
    
    if ($_GET['req'] === "delete") {
        $motif->deleteExpenseMotif($id);
        header("Location: expensesmotif?msg=Motif de dépense supprimé avec succès !");
        exit();
    }
     elseif (isset($_GET['id']) && $_GET['req']) {
    require_once("config.php");
    $sc = new expensemotif();
    $id = $_GET['id'];
    if ($_GET['req'] === "desactivate") {
        $sc->toggleMotif($id, 'inactive');
        header("Location: expensesmotif?msg=Motif désactivé avec succès !");
        exit;
    } elseif ($_GET['req'] === "activate") {
        $sc->toggleMotif($id, 'active');
        header("Location: expensesmotif?msg=Motif activé avec succès !");
        exit;
    } else {
        header("Location: expensesmotif?error=Requête invalide");
        exit;
    }
        } else {
        header("Location: expensesmotif?error=Requête invalide");
        exit();
    }
} else {
    header("Location: expensesmotif?error=Requête invalide");
    exit();
}
?>