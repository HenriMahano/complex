<?php

require_once("config.php");

$data = new library();

if(isset($_POST['addBook'])){

$title = $_POST['title'];
$author = $_POST['author'];
$shelf = $_POST['shelf'];
$quantity = $_POST['quantity'];

$data->addBook($title,$author,$shelf,$quantity);

header("Location:books?msg=Livre ajouté");
exit();

}


if(isset($_GET['req']) && $_GET['req']=="delete"){

$id = $_GET['id'];

$data->deleteBook($id);

header("Location:books?msg=Livre supprimé");
exit();
}