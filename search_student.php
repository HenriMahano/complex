<?php
require_once("config.php");

if(isset($_GET['query'])){
    $search = $_GET['query'];
    $db = new student();
    $students = $db->searchStudents($search);

    foreach($students as $s){
        $photo = !empty($s['image']) ? 'images/student/'.$s['image'] : 'images/user/user.png';
        echo '<a href="#" class="list-group-item list-group-item-action d-flex align-items-center"
            onclick="selectStudent('.$s['id'].', \''.$s['fname'].' '.$s['lname'].' '.$s['sname'].'\', \''.$s['matricule'].'\', \''.$photo.'\')"
            style="padding:5px 10px;">

            <img src="'.$photo.'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;margin-right:10px;">
            <div>
                <span style="color:blue;font-weight:bold;">'.$s['matricule'].'</span> - 
                <span>'.$s['fname'].' '.$s['lname'].' '.$s['sname'].'</span>
            </div>
        </a>';
    }
}