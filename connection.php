<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "furniture_db";   // Change this if your database has a different name

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>