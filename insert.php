<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO Students (firstname, lastname, email, grade)
        VALUES 
        ('Ali', 'Hassan', 'ali@school.com', 'A'),
        ('Zain', 'Javed', 'zain@school.com', 'B')";

if ($conn->query($sql) === TRUE) {
    echo "Record inserted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>




