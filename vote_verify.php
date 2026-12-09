<?php
// vote_verify.php - Vérification AJAX du matricule
session_start();
require_once("config.php");

header('Content-Type: application/json');

if (!isset($_GET['matricule'])) {
    echo json_encode(['error' => 'Matricule requis']);
    exit();
}

$matricule = trim($_GET['matricule']);

$pdo = new PDO(DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$year = $pdo->query("SELECT id FROM year_tb WHERE active=1 LIMIT 1")->fetch();
if (!$year) {
    echo json_encode(['error' => 'Aucune année active']);
    exit();
}
$year_id = $year['id'];

$stmt = $pdo->prepare("
    SELECT s.id, s.fname, s.lname, s.sname, s.matricule, se.class_id
    FROM student_tb s
    JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
    JOIN year_tb y ON y.id=se.year_id AND y.active=1
    WHERE s.matricule = ?
    LIMIT 1
");
$stmt->execute([$matricule]);
$student = $stmt->fetch();

if (!$student) {
    echo json_encode(['error' => 'Élève introuvable ou non inscrit cette année']);
    exit();
}

// ✅ Vérifier s'il a déjà voté
$chkCmd = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='commandant'");
$chkCmd->execute([$year_id, $student['id']]);
$chkChef = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='chef_classe'");
$chkChef->execute([$year_id, $student['id']]);

$hasVoted = ($chkCmd->fetch() || $chkChef->fetch());

echo json_encode([
    'id' => $student['id'],
    'name' => trim($student['fname'] . ' ' . $student['lname'] . ' ' . $student['sname']),
    'matricule' => $student['matricule'],
    'class_id' => $student['class_id'],
    'has_voted' => $hasVoted
]);