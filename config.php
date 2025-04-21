<?php
// Database connection settings
$host = "localhost";         // Database host (e.g., localhost)
$dbname = "healthy_habitat"; // Database name
$username = "root";          // Database username (default for XAMPP)
$password = "";              // Database password (empty by default for XAMPP)

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
