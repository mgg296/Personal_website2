<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "m_personal_website";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname
);
if($conn->connect_error){
    die("connection failed: " .$conn->connect_error);
}

$conn->set_charset("utf8mb4");
//echo "Database connected successfully";
?>