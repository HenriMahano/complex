<?php
// search_student_ajax.php
session_start();
require_once("config.php");

if (!isset($_GET['query'])) {
    echo json_encode([]);
    exit();
}

if (!class_exists('VoteSystem')) {
    require_once("classes/VoteSystem.php");
}

$voteSystem = new VoteSystem();
$students = $voteSystem->searchStudents($_GET['query']);
echo json_encode($students);