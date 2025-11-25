<?php
$servername = "localhost"; // Use 'localhost' for XAMPP
$username = "root";        // Default XAMPP MySQL user
$password = "";            // Default XAMPP MySQL password (empty for root)
$dbname = "edoc";          // Database name

$database = new mysqli($servername, $username, $password, $dbname);

if ($database->connect_error) {
    die("Connection failed: " . $database->connect_error);
}

// Optional: Set character encoding to avoid issues with special characters
$database->set_charset('utf8mb4');
?>