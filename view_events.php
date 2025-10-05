<?php
include 'dbconnection.php';

$sql = "SELECT * FROM events ORDER BY created_at DESC";
$result = $conn->query($sql);

echo "<h1 style='font-family:Poppins, sans-serif; background:#0984e3; color:white; padding:15px;'>All Events</h1>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; background:white; width:60%; margin:20px auto; padding:15px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.2); font-family:Poppins, sans-serif;'>";
        echo "<h2 style='color:#0984e3;'>" . htmlspecialchars($row['event_name']) . "</h2>";
        echo "<p>" . htmlspecialchars($row['event_desc']) . "</p>";
        echo "<a href='update_event.php?id=" . $row['id'] . "' style='color:#27ae60;'>Edit</a>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center;'>No events found.</p>";
}

$conn->close();
?>
