<?php
if (isset($_POST['submit'])) {
    require_once ("config.php");
    $sc = new classes();
    $classe = $_POST["class"];
    $option_id = $_POST["option_id"];
    $year_id = $_POST["year_id"];
    $lettre= $_POST['doubl'];
    $class_final=$classe.$lettre;
    $sc->setclass($class_final);
    $sc->setoption_id($_POST['option_id']);
    $sc->setyear_id($_POST['year_id']);                                              
    if ($sc->checkclass($class_final,$option_id,$year_id    )) {
        header("Location: class?error= Cette Classe existe déjà dans notre base des données");
        exit();
    } else {
        $sc->insertData();
        header("Location: class?msg= Classe ajoutée avec succès !");
        exit();
    }
}


if (isset($_GET['id']) && isset($_GET['req'])) {
    require_once ("config.php");
    $record = new classes();
    if ($_GET['req'] == "delete") {
        $record->setId($_GET['id']);
        $record->delete();
        header("Location: class?msg=Classe supprimée avec succès !");
        exit();

           
    }
}
