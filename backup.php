<?php
session_start();

$host = "localhost";
$user = "root";
$password = "InstigoBC01";
$dbname = "complex_db";

$date = date("d-m-Y_H-i-s");
$file = "complex_db_$date.sql";

header("Content-Type: application/sql");
header("Content-Disposition: attachment; filename=$file");

$command = "D:\Server\mysql\bin\mysqldump --user=$user --password=$password --host=$host $dbname";

passthru($command);

exit();
?>