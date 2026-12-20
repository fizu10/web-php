<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "tb-nama";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if ($db->connect_error){
    echo "database Error";
    die("error!");
}


?>