<?php
$servername = "localhost";
$username = "root";      // default XAMPP username
$password = "";          // default password
$dbname = "odgo_system"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "Database connected successfully!";
?>