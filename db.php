<?php
$conn = mysqli_connect("localhost", "root", "", "eventoe");


if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

session_start();
?>