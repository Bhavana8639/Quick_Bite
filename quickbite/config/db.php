<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "quickbite";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

//session_start();
?>
