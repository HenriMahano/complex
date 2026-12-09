<?php
session_start();
require_once("config.php");
 
$userObj = new User();
 
// ---------------------------
// AJOUTER UN UTILISATEUR
// ---------------------------
if (isset($_POST['addUser'])) {
    $userObj->setUsername(trim($_POST['username']));
    $userObj->setUserFname(trim($_POST['user_fname']));
    $userObj->setUserLname(trim($_POST['user_lname']));
    $userObj->setUserSname(trim($_POST['user_sname']));
    $userObj->setFonction(trim($_POST['fonction']));
    $userObj->setPwd(trim($_POST['pwd']));
    $userObj->setPhone(trim($_POST['phone']));
 
    // Gestion image
    $imageName = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "images/user/" . $imageName);
    }
    $userObj->setImage($imageName);
 
    $id = $userObj->addUser();
    header("Location: user.php?" . ($id ? "success=add" : "error=add"));
    exit();
}
 
// ---------------------------
// MODIFIER UN UTILISATEUR (profil)
// ---------------------------
if (isset($_POST['edit'])) {
    $userObj->setId($_POST['id']);
    $userObj->setUserFname(trim($_POST['user_fname']));
    $userObj->setUserLname(trim($_POST['user_lname']));
    $userObj->setUserSname(trim($_POST['user_sname']));
    $userObj->setPhone(trim($_POST['phone']));
 
    // Gestion image — seulement si une nouvelle image est uploadée
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "images/user/" . $imageName);
        $userObj->setImage($imageName);
    }
 
    header("Location: dashboard?" . ($userObj->updateUser() ? "msg=Informations modifiées" : "error=Informations pas modifiées"));
    exit();
}
 
// ---------------------------
// CHANGER LE MOT DE PASSE
// ---------------------------
if (isset($_POST['change'])) {
    $id = $_POST['id'];
    $old = trim($_POST['old']);
    $pwd = trim($_POST['pwd']);
    $confirm = trim($_POST['copass']);
 
    if ($userObj->checkPassword($old, $_SESSION['id'])) {
        if ($pwd === $confirm) {
            $userObj->changePass($id,$pwd);
            header("Location: dashboard?msg=Mot de passe changé");
        } else {
            header("Location: dashboard?error=Le nouveau mot de passe ne correspond pas à la confirmation");
        }
    } else {
        header("Location: dashboard?error=Mot de passe actuel incorrect");
    }
    exit();
}
 
// ---------------------------
// ACTIVER / DESACTIVER / RESTAURER
// ---------------------------
if (isset($_GET['id']) && isset($_GET['req'])) {
    $id = $_GET['id'];
    $req = $_GET['req'];
 
    if ($req === "desactivate") {
        $userObj->toggleUser($id, 0);
        header("Location: user?msg=Utilisateur désactivé");
    } elseif ($req === "activate") {
        $userObj->toggleUser($id, 1);
        header("Location: user?msg=Utilisateur activé");
    } elseif ($req === "restaure") {
        $userObj->restaurePass($id);
        header("Location: user?msg=Mot de passe restauré");
    } else {
        header("Location: user?error=Requête invalide");
    }
    exit();
}
 