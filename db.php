<?php
$servername = "localhost";
$username   = "root";   // XAMPP default user
$password   = "9652";       // leave empty if no password set
$database   = "interview_portal";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>