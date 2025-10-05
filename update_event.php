<?php
include 'dbconnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['event_name']);
        $desc = $conn->real_escape_string($_POST['event_desc']);

        $sql = "UPDATE events SET event_name='$name', event_desc='$desc' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green; font-family:Poppins, sans-serif; text-align:center;'>✅ Event Updated!</p>";
            echo "<a href='view_events.php' style='color:#0984e3;'>Back to Events</a>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";
        }
    } else {
        $res = $conn->query("SELECT * FROM events WHERE id=$id");
        $row = $res->fetch_assoc();
        ?>
        <form method="POST" style="text-align:center; font-family:Poppins, sans-serif;">
            <h2>Edit Event</h2>
            <input type="text" name="event_name" value="<?php echo htmlspecialchars($row['event_name']); ?>" required><br><br>
            <textarea name="event_desc" rows="4" cols="40" required><?php echo htmlspecialchars($row['event_desc']); ?></textarea><br><br>
            <button type="submit">Update</button>
        </form>
        <?php
    }
}
$conn->close();
?>
