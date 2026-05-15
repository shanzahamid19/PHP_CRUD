<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT studentID, firstname, lastname, grade FROM Students";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["studentID"] .
             " Name: " . $row["firstname"] .
             " " . $row["lastname"] .
             " Grade: " . $row["grade"] . "<br>";
    }

} else {
    echo "No records found.";
}

$conn->close();
?>


