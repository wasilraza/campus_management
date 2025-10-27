<?php
// config.php
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default is empty
$dbname = "campus_management";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
