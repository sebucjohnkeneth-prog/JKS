<?php session_start(); ?>

<?php

$db_hostname = "localhost";
$db_usename = "root"; 
$db_password = "";
$db_name = "sebuc";

$connection = new mysqli(hostname: $db_hostname, 
username: $db_usename, password: $db_password, 
database: $db_name);

if ($connection->connect_error) {
    die("Connection failed: " .$connection->connect_error);
}else {
 //echo "Connected successfully";
}