<?php
// Database configuration
$host     = "localhost";
$user     = "root";
$password = "";          // Default XAMPP password
$database = "users_db";
$port     = 3307;

// Create connection
$conn = new mysqli($host, $user, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to prevent encoding issues
$conn->set_charset("utf8mb4");
?>
