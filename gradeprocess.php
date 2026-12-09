<?php
session_start();
require_once("config.php");

$gradeObj   = new Grade();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];

// --- AJOUTER MATIÈRE ---
if (isset($_POST['addCourse'])) {
    $ok = $gradeObj->addCourse(
        trim($_POST['name']),
        strtoupper(trim($_POST['code'])),
        (int)$_POST['coefficient'],
        (int)$_POST['max_periode'],
        (int)$_POST['class_id'],
        (int)($_POST['ordre']??0)
    );
    header("Location: matieres.php?class_id=".(int)$_POST['class_id']."&".($ok?"success=add":"error=add"));
    exit();
}

// --- MODIFIER MATIÈRE ---
if (isset($_POST['editCourse'])) {
    $ok = $gradeObj->updateCourse(
        (int)$_POST['course_id'],
        trim($_POST['name']),
        strtoupper(trim($_POST['code'])),
        (int)$_POST['coefficient'],
        (int)$_POST['max_periode'],
        (int)($_POST['ordre']??0)
    );
    header("Location: matieres.php?class_id=".(int)$_POST['class_id']."&".($ok?"success=edit":"error=edit"));
    exit();
}

// --- SUPPRIMER MATIÈRE ---
if (isset($_GET['req']) && $_GET['req']==='delcourse') {
    $ok = $gradeObj->deleteCourse((int)$_GET['id']);
    header("Location: matieres.php?class_id=".(int)$_GET['class_id']."&".($ok?"msg=Matière supprimée":"error=Erreur"));
    exit();
}

// --- ENREGISTRER NOTES ---
if (isset($_POST['saveGrades'])) {
    $class_id = (int)$_POST['class_id'];
    $year_id  = (int)$_POST['year_id'];
    $grades   = $_POST['grades'] ?? [];
    $errors   = 0;
    foreach ($grades as $sid => $courses) {
        foreach ($courses as $cid => $types) {
            foreach ($types as $type => $pts) {
                if ($pts!=='' && $pts!==null) {
                    if (!$gradeObj->saveGrade((int)$sid,(int)$cid,$year_id,$type,(float)$pts)) $errors++;
                }
            }
        }
    }
    header("Location: points.php?class_id=$class_id&".($errors===0?"success=save":"error=save"));
    exit();
}

// --- ENREGISTRER CONDUITE (par période : 1,2,3,4) ---
if (isset($_POST['saveConduct'])) {
    $student_id = (int)$_POST['student_id'];
    $yr         = (int)$_POST['year_id'];
    $class_id   = (int)$_POST['class_id'];
    foreach ([1,2,3,4] as $sem) {
        $gradeObj->saveConduct($student_id,$yr,$sem,trim($_POST['cond'.$sem]??''));
    }
    header("Location: bulletins.php?class_id=$class_id&student_id=$student_id&success=conduct");
    exit();
}

// --- ENREGISTRER REPÊCHAGE ---
if (isset($_POST['saveRepechage'])) {
    $student_id = (int)$_POST['student_id'];
    $yr         = (int)$_POST['year_id'];
    $class_id   = (int)$_POST['class_id'];
    $rep        = $_POST['repechage'] ?? [];
    $errors     = 0;
    foreach ($rep as $cid => $pts) {
        if ($pts!=='' && $pts!==null) {
            if (!$gradeObj->saveRepechage($student_id,(int)$cid,$yr,(float)$pts)) $errors++;
        }
    }
    header("Location: bulletins.php?class_id=$class_id&student_id=$student_id&".($errors===0?"success=rep":"error=rep"));
    exit();
}

header("Location: points.php");
exit();
