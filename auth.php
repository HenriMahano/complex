<?php
session_start();
require_once("config.php");

$userObj = new User();

// Liste des pages **publiques** (login, register, etc.)
$public_pages = ['index.php'];

// Nom de la page actuelle
$current_page = basename($_SERVER['PHP_SELF']);

// Si la page n'est pas publique et que l'utilisateur n'est pas connecté
if (!in_array($current_page, $public_pages) && !isset($_SESSION['id'])) {
    header("Location: index.php?error=Veuillez vous connecter");
    exit();
}

// Déconnexion automatique après 15 minutes
$timeout_duration = 900; // 15 min

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.php?error=Session expirée, reconnectez-vous");
    exit();
}

$_SESSION['last_activity'] = time();

// Récupérer l'utilisateur si connecté
if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $user = $userObj->getUserById($user_id);
    if (!$user) {
        session_unset();
        session_destroy();
        header("Location: index.php?error=Utilisateur introuvable");
        exit();
    }
}