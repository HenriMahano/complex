<?php

require_once("config.php");

$library = new library();

/*
------------------------------------
EMPRUNTER UN LIVRE
------------------------------------
*/

if(isset($_POST['borrow'])){

    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $yearObj = new schoolyear();
    $year = $yearObj->getActiveYear();
    $year_id = $year['id'];
    $result = $library->borrowBook($student_id,$book_id, $year_id);

    // élève a atteint la limite
    if($result == "limit"){

        header("Location:books?error=Limite atteinte vous déténez encore un livre 🤔");
        exit;

    }

    // livre non disponible
    if($result == "not_available"){

        header("Location:books?error=Désolé, livre non disponible");
        exit;

    }

    // succès
    
    header("Location:books?msg=Livre emprunté");
    exit;

}


/*
------------------------------------
RETOURNER UN LIVRE
------------------------------------
*/

if(isset($_GET['req']) && $_GET['req']=="return"){

    $borrow_id = $_GET['id'];
    $book_id = $_GET['book_id'];

    $library->returnBook($borrow_id,$book_id);

    header("Location:borrow_list?msg=returned");
    exit;

}

?>