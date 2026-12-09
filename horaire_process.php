<?php
session_start();
require_once("config.php");

$schedObj   = new Schedule();
$yearObj    = new schoolyear();
$activeYear = $yearObj->getActiveYear();
$year_id    = $activeYear['id'];

$req = $_GET['req'] ?? $_POST['req'] ?? '';

switch ($req) {

    case 'save_slot':
        $res = $schedObj->saveSlot(
            (int)$_POST['class_id'],
            (int)$_POST['teacher_id'],
            (int)$_POST['course_id'],
            $_POST['day'],
            (int)$_POST['slot_id'],
            trim($_POST['salle'] ?? ''),
            (int)$_POST['year_id']
        );
        $cid = (int)$_POST['class_id'];
        if ($res['ok']) {
            header("Location: horaire.php?class_id=$cid&success=1");
        } else {
            header("Location: horaire.php?class_id=$cid&error=".urlencode($res['error']));
        }
        break;

    case 'del_schedule':
        $schedObj->deleteSlotFromSchedule(
            (int)$_POST['class_id'],
            $_POST['day'],
            (int)$_POST['slot_id'],
            (int)$_POST['year_id']
        );
        header("Location: horaire.php?class_id=".(int)$_POST['class_id']."&success=1");
        break;

    case 'add_slot':
        $schedObj->addSlot(
            $_POST['start_time'],
            $_POST['end_time'],
            trim($_POST['label'] ?? ''),
            (int)$_POST['ordre']
        );
        header("Location: horaire.php?msg=Créneau ajouté");
        break;

    case 'del_slot':
        $schedObj->deleteSlot((int)$_GET['id']);
        header("Location: horaire.php?msg=Créneau supprimé");
        break;

    case 'add_teacher':
        $schedObj->addTeacher(
            (int)$_POST['user_id'],
            trim($_POST['name']),
            strtoupper(trim($_POST['short'])),
            trim($_POST['phone'] ?? '')
        );
        header("Location: horaire.php?msg=Enseignant ajouté");
        break;

    case 'del_teacher':
        $schedObj->deleteTeacher((int)$_GET['id']);
        header("Location: horaire.php?msg=Enseignant supprimé");
        break;

    default:
        header("Location: horaire.php");
}
exit();