<?php
session_start();

// Supprimer uniquement l'élève en cours
unset($_SESSION['student_id']);

// Redirection vers recherche
header("Location: search");
exit;