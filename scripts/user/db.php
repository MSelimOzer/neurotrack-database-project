<?php
// db.php – MySQL connection helper
// Usage: require_once 'db.php'; then use $conn

$host   = 'localhost';
$dbname = 'cognitive_db';
$user   = 'root';
$pass   = '';          // XAMPP default has no password

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die('<p style="color:red">Database connection failed: ' . $conn->connect_error . '</p>');
}
$conn->set_charset('utf8mb4');
