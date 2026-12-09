<?php
session_start();
require_once("config.php"); // contient la classe Attendance et la connexion PDO

header('Content-Type: application/json');

$rfid = $_POST['rfid'] ?? '';

if (!$rfid) {
    echo json_encode(['success' => false, 'message' => 'Aucun code RFID fourni']);
    exit();
}

$attendanceObj = new Attendance();

// Récupérer l'étudiant par RFID
$student = $attendanceObj->getStudentByRFID($rfid);

if (!$student) {
    echo json_encode(['success' => false, 'message' => 'Carte non reconnue']);
    exit();
}

// Marquer la présence
$result = $attendanceObj->markAttendance($student['id'], $rfid);

if ($result === 'already_marked') {
    echo json_encode(['success' => false, 'message' => 'Vous êtes déjà marqué présent aujourd’hui ⚠️']);
    exit();
} elseif ($result === 'success') {
    echo json_encode([
        'success' => true,
        'student' => [
            'fname' => $student['fname'],
            'lname' => $student['lname'],
            'sname' => $student['sname'],
            'matricule' => $student['matricule'],
            'class' => $student['class'],
            'option_name' => $student['option_name'],
            'image' => $student['image'] ?? 'user.png'
        ]
    ]);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit();
}