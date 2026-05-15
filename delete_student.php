<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get ID from URL
$id = intval($_GET['id']);

$sql = "DELETE FROM Students WHERE studentID=$id";

if ($conn->query($sql) === TRUE) {
    echo "Student deleted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>