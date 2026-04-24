<?php
$host = "localhost";  // Change if necessary
$dbname = "reservation"; // Update with your database name
$username = "root";   // Change if necessary
$password = "";       // XAMPP default is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
