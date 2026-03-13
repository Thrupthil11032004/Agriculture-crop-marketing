<?php
$servername = "localhost";
$username   = "root";
$password   = ""; // change if you have set a password
$dbname     = "agri_market";
$port       = 3306; // default MySQL port

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset safely
if (!$conn->set_charset("utf8")) {
    die("Error loading character set utf8: " . $conn->error);
}
?>
