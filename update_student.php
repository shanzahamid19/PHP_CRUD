<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['student_id'];
$grade = $_POST['grade'];

$sql = "UPDATE Students SET grade='$grade' WHERE studentID=$id";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>

