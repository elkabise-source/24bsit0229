<?php
// config.php - Database + Session (include in every protected page)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$servername = "localhost";
$username = "root";
$password = "";           // Change if you set a MySQL password
$dbname = "eli_fitness";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create uploads folder if it doesn't exist (run once)
if (!file_exists('uploads')) {
    mkdir('uploads', 0755, true);
}
?>