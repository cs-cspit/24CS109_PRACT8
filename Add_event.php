<?php
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['event_name']);
    $desc = $conn->real_escape_string($_POST['event_desc']);

    $sql = "INSERT INTO events (event_name, event_desc) VALUES ('$name', '$desc')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='font-family:Poppins, sans-serif; text-align:center; color:green;'> Event Added Successfully!</p>";
        echo "<a href='index.html' style='text-decoration:none; color:#0984e3;'>Go Back</a>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";
    }
}
$conn->close();
?>
