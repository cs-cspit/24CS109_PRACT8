<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pract8"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("<p style='color:red; font-family:Poppins, sans-serif;'>Database Connection Failed: " . $conn->connect_error . "</p>");
}
?>
