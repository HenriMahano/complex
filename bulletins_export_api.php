
<?php
// API AJAX pour compter les élèves selon le filtre
session_start();
require_once("config.php");
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$type   = $_GET['type']   ?? '';
$id     = (int)($_GET['id'] ?? 0);

if ($action === 'count' && $id) {
    $yearObj    = new schoolyear();
    $activeYear = $yearObj->getActiveYear();
    $year_id    = $activeYear['id'];
    $pdo        = (new student())->getConnection();

    if ($type === 'class') {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM student_enrollment_tb se
             WHERE se.class_id=? AND se.status='active' AND se.year_id=?"
        );
        $stmt->execute([$id, $year_id]);
    } elseif ($type === 'option') {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM student_enrollment_tb se
             JOIN class_tb c ON c.id=se.class_id
             WHERE c.option_id=? AND se.status='active' AND se.year_id=?"
        );
        $stmt->execute([$id, $year_id]);
    } else {
        echo json_encode(['count'=>0]); exit();
    }

    echo json_encode(['count' => (int)$stmt->fetchColumn()]);
    exit();
}
