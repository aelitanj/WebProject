<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_time, location, max_participants) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $_POST['title'], $_POST['description'], $_POST['date'], $_POST['time'], $_POST['location'], $_POST['maxp']);

if ($stmt->execute()) {
    header("Location: dashboard.php");
} else {
    echo "Error: " . $conn->error;
}
exit();
?>
