<?php
require_once("config.php");

if (!isset($_SESSION['id']) || !isset($_SESSION['session_id'])) {
    header("Location: index");
    exit();
}

$userObj = new User();



// Vérifie que la session existe encore
$session = $userObj->checkCurrentSession($_SESSION['session_id']);
if (!$session) {
    $userObj->logoutUserSession($_SESSION['session_id']);
    session_destroy();
    header("Location: index?error=Votre session a expiré");
    exit();
}
// Met à jour l'activité
$userObj->updateLastActivity($_SESSION['session_id']);
?>