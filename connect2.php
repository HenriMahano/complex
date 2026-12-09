<?php
	$con = new mysqli("localhost","root","","complex_db");
	if($con->connect_error){
		die("Connection Erroné".$con->connect_error);
	}
?>