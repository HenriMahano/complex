<?php
if (isset($_POST['submit'])) {
    require_once ("config.php");
    $sc = new schoolyear();
    $sc->setyear($_POST['year']);
    $sc->setactive($_POST['active']);
    $sc->setstart_date($_POST['start_date']);
    $sc->setend_date($_POST['end_date']);
    if ($sc->checkyear($_POST['year'])) {
        header("Location: year?error= Cette année scolaire existe déjà dans notre base des données");
        exit();
    } else {
        $sc->insertData();
        header("Location: year?msg= Enregistrée ");
        exit();
    }
}


elseif (isset($_GET['id']) && isset($_GET['year']) && isset($_GET['req'])) {
    require_once ("config.php");
    $record = new schoolyear();
    if ($_GET['req'] === "delete") {
        $record->setId($_GET['id']);
        $record->setyear($_GET['year']);
        if ($record->checkActiveYear($_GET['year'])) {
            header("Location: year?error=Impossible, Année en cours!");
            exit();
        } else {
            $record->delete();
            header("Location: year?msg=Année supprimée avec succès !");
            exit();
        }

           
    }
}

elseif (isset($_GET['id']) && isset($_GET['req']) && $_GET['req'] === 'activate') {
    require_once("config.php");
    $sc = new schoolyear();
    $sc->setid($_GET["id"]);
    $sc->updateActive();

header("Location: year?msg=Année activée");
}
else {
    // Redirige vers la liste avec paramètre pour erreur
    header("Location: year?error=Requête invalide");
    exit;
}
