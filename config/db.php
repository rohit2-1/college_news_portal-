<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "college_portal";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>