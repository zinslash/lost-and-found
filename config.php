<?php
$host = "localhost";
$port = 4306; 
$user = "root";
$pass = "";
$db_name = "lost_and_found_db"; 


$conn = new mysqli($host, $user, $pass, $db_name, $port);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 ?> 
