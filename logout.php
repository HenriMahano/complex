<?php

session_start();
require_once("config.php");

$userObj = new User();

if(isset($_SESSION['id']))
{
$userObj->logoutUserSession($_SESSION['session_id']);
}
session_unset();
session_destroy();

header("Location: index");
exit();