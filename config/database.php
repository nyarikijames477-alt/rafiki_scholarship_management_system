<?php
// ============================================================
// Database connection (PDO)
// XAMPP defaults: host=localhost, user=root, password empty
// ============================================================

$host     = 'localhost';
$dbname   = 'rafiki_scholarship';
$username = 'root';
$password = ''; // XAMPP default MySQL password is empty

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    // Throw exceptions on errors, return associative arrays
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed. Make sure MySQL is running in XAMPP and database.sql has been imported.");
}
