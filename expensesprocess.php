<?php
require_once("config.php");

if(isset($_POST['submit'])){

    if(empty($_POST['fees_id']) || empty($_POST['motif_id']) || empty($_POST['eamount'])){

        header("Location: expenses.php?error=Veuillez remplir tous les champs");
        exit();

    }else{

        $expenseObj = new expense();
        $yearObj = new schoolyear(); // 🔥 AJOUT

        $year = $yearObj->getActiveYear();
        $year_id = $year['id'];

        $description = $_POST['description'];
        $fees_id = $_POST['fees_id'];
        $motif_id = $_POST['motif_id'];
        $eamount = $_POST['eamount'];
        $created_by = $_POST['created_by'];

        $expenseObj->insertExpense($description, $fees_id, $motif_id, $eamount, $created_by, $year_id);

        header("Location: expenses?success=Dépense enregistrée et en attente d'approbation");
        exit();
    }
}

elseif (isset($_GET['id']) && isset($_GET['req'])) {

    $sc = new expense();
    $id = $_GET['id'];

    if ($_GET['req'] === "reject") {

        $sc->approveExpense($id, 'Rejected');
        header("Location: expenses?msg=Dépense rejetée 😢 !");
        exit;

    } elseif ($_GET['req'] === "approve") {

        $sc->approveExpense($id, 'Approved');
        header("Location: expenses?msg=Dépense approuvée 😀!");
        exit;

    } else {

        header("Location: expenses?error=Requête invalide");
        exit;
    }

}else{

    header("Location: expenses?error=Requête invalide");
    exit();

}
