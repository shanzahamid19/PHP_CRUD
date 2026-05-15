<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM Students 
        WHERE class='10A' 
        ORDER BY marks DESC 
        LIMIT 3";

$result = $conn->query($sql);

echo "<h2>Top 3 Students of Class 10A</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Grade</th>
<th>Marks</th>
<th>Class</th>
<th>City</th>
</tr>";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>".$row['studentID']."</td>
        <td>".$row['firstname']." ".$row['lastname']."</td>
        <td>".$row['grade']."</td>
        <td>".$row['marks']."</td>
        <td>".$row['class']."</td>
        <td>".$row['city']."</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No students found</td></tr>";
}
echo "</table>";

$conn->close();
?>
