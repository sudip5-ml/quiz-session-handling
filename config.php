<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quizb_app";

// Create connection WITH database name
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>