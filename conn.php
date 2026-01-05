<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
$hostname = "localhost";
$username = "root";
$password = "";
$database = "project";

// Create connection
$con = mysqli_connect($hostname, $username, $password, $database);

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: Set charset to avoid issues
mysqli_set_charset($con, "utf8");
?>
