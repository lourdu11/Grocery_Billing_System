<?php
// File: config.php
// Database configuration and session start

session_start();

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "grocery_billing_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");
?>