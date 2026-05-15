<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add new columns (if not exists)
$conn->query("ALTER TABLE Students ADD marks INT");
$conn->query("ALTER TABLE Students ADD class VARCHAR(10)");
$conn->query("ALTER TABLE Students ADD city VARCHAR(20)");

// Update old record (ID = 1)
$conn->query("UPDATE Students 
              SET marks=80, class='10A', city='Karachi' 
              WHERE studentID=1");

// Insert new records
$sql = "INSERT INTO Students (firstname, lastname, email, roll_no, grade, marks, class, city)
VALUES 
('Sara', 'Khan', 'sara@school.com', 102, 'A', 88, '10A', 'Lahore'),
('Ahmed', 'Ali', 'ahmed@school.com', 103, 'B', 75, '10B', 'Karachi'),
('Hina', 'Raza', 'hina@school.com', 104, 'A', 91, '10A', 'Islamabad'),
('Usman', 'Sheikh', 'usman@school.com', 105, 'C', 65, '10C', 'Multan')";

if ($conn->query($sql) === TRUE) {
    echo "Columns added, old record updated, and new records inserted!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>

