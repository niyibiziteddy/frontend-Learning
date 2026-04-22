<?php

$dbserver = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "taskmanager";

$conn = "";

$conn = mysqli_connect($dbserver, $dbuser, $dbpass, $dbname);
if (!$conn){
    echo "Connection error";
}

?>