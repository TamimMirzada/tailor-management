<?php
$host = "localhost";
$db = "tailoring_db";
$user = "root";
$password = "";

// Create a connection to the MySQL database
$conn = new mysqli($host, $user, $password, $db);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Error connecting to the database: " . $conn->connect_error);
}
?>

