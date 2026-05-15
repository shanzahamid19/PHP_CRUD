<?php
$conn = new mysqli("localhost", "root", "");

$sql = "DROP DATABASE schoolDB";

// OR delete table
// $sql = "DROP TABLE Students";

if ($conn->query($sql) === TRUE) {
    echo "Deleted successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
