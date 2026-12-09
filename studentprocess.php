<?php
if (isset($_POST['submit'])) {

    require_once("config.php");
    $stuObj = new student();

    // ======================
    // Récupération des champs
    // ======================
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $sname = $_POST['sname'] ?? '';
    $pob   = $_POST['pob'] ?? '';
    $dob   = $_POST['dob'] ?? '';
    $sex   = $_POST['sex'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $father = $_POST['father'] ?? '';
    $fatherprofession = $_POST['fatherprofession'] ?? '';

    $mother = $_POST['mother'] ?? '';
    $motherprofession = $_POST['motherprofession'] ?? '';

    $address = $_POST['address'] ?? '';
    $provschool = $_POST['provschool'] ?? '';

    $matricule = '';

    // ======================
    // Validation minimale
    // ======================
    if(!$fname || !$lname || !$pob || !$dob || !$sex || !$address || !$provschool){
        die("Veuillez remplir tous les champs obligatoires !");
    }

    // ======================
    // INSERT STUDENT
    // ======================
    $student_id = $stuObj->insertStudent(
        $fname,
        $lname,
        $sname,
        $pob,
        $dob,
        $sex,
        $phone,
        $father,
        $fatherprofession,
        $mother,
        $motherprofession,
        $address,
        $provschool,
        $_FILES['image'] ?? null,
        $matricule
    );

    // ======================
    // ENROLLMENT
    // ======================
    $class_id = $_POST['class_id'] ?? null;

    if ($class_id) {
        $stuObj->insertEnrollment($student_id, $class_id);
    }

    // ======================
    // REDIRECTION
    // ======================
    header("Location: student?msg=Élève inscrit avec succès ! Matricule: $matricule");
    exit();
}


// ======================
// DELETE STUDENT
// ======================
if(isset($_GET['id']) && isset($_GET['req'])){

    require_once("config.php");
    $record = new student();

    if($_GET['req'] == "delete"){
        $record->setId($_GET['id']);
        $record->deleteStudent($_GET['id']);

        header("Location: student?msg=Élève supprimé avec succès !");
        exit();
    } else {
        header("Location: student?error=Requête invalide");
        exit();
    }
}
?>