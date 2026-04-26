<?php

$dbserver = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "taskmanager";

$conn = null;

$conn = mysqli_connect($dbserver, $dbuser, $dbpass, $dbname);
if (!$conn){
    echo "Connection error";
}

?>