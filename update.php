<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, location=?, max_participants=? WHERE id=?");
    $stmt->bind_param("sssssii", $_POST['title'], $_POST['description'], $_POST['date'], $_POST['time'], $_POST['location'], $_POST['maxp'], $id);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Event</title>
</head>
<body>
    <h2>Update Event</h2>
    <form method="post">
        <input name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required><br>
        <input name="description" value="<?php echo htmlspecialchars($data['description']); ?>" required><br>
        <input type="date" name="date" value="<?php echo $data['event_date']; ?>" required><br>
        <input type="time" name="time" value="<?php echo $data['event_time']; ?>" required><br>
        <input name="location" value="<?php echo htmlspecialchars($data['location']); ?>" required><br>
        <input type="number" name="maxp" value="<?php echo $data['max_participants']; ?>" required><br><br>
        <button type="submit" name="update">Update</button>
        <a href="dashboard.php">Cancel</a>
    </form>
</body>
</html>