<?php
require_once("config.php");

if(isset($_POST['save'])){

    $student_id = $_POST['student_id'];
    $uid = trim($_POST['rfid']);

    $db = new student();

    $result = $db->assignRFID($student_id,$uid);

    if($result == "exist"){
        header("Location:rfid_register?error=Carte appartenant à un autre");
    }else{
        header("Location:rfid_register?msg=Carte inserée");
    }
}