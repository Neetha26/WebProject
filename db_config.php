<?php
$host = "localhost";  // Change if your database is hosted elsewhere
$dbname = "reservation"; // Change to your actual database name
$username = "root";   // Default XAMPP username
$password = "";       // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
