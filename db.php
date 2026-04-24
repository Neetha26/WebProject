<?php
$servername = "localhost"; // Default for XAMPP
$username = "root"; // Default MySQL username
$password = ""; // Default XAMPP has no password
$dbname = "reservation"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
