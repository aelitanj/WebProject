<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
    
    <h3>Add Event</h3>
    <form method="post" action="insert.php">
        <input name="title" placeholder="Title" required><br>
        <input name="description" placeholder="Description" required><br>
        <input type="date" name="date" required><br>
        <input type="time" name="time" required><br>
        <input name="location" placeholder="Location" required><br>
        <input type="number" name="maxp" placeholder="Max Participants" required><br><br>
        <button type="submit">Add Event</button>
    </form>
    
    <hr>
    
    <h3>Event List</h3>
    <table border="1" cellpadding="5">
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Date</th>
        <th>Time</th>
        <th>Location</th>
        <th>Max Participants</th>
        <th>Action</th>
    </tr>
    
    <?php
    $result = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row['title']) . "</td>
            <td>" . htmlspecialchars($row['description']) . "</td>
            <td>{$row['event_date']}</td>
            <td>{$row['event_time']}</td>
            <td>" . htmlspecialchars($row['location']) . "</td>
            <td>{$row['max_participants']}</td>
            <td>
                <a href='update.php?id={$row['id']}'>Update</a> |
                <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
            </td>
        </tr>";
    }
    ?>
    </table>
    
    <br>
    <a href="logout.php">Logout</a>
</body>
</html>
