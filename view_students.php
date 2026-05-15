<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM Students");

echo "<h2>Student Records</h2>";
echo "<table border='1'>
<tr>
<th>ID</th>
<th>First Name</th>
<th>Last Name</th>
<th>Email</th>
<th>Roll No</th>
<th>Grade</th>
<th>Joined On</th>
<th>Action</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>".$row['studentID']."</td>
    <td>".$row['firstname']."</td>
    <td>".$row['lastname']."</td>
    <td>".$row['email']."</td>
    <td>".$row['roll_no']."</td>
    <td>".$row['grade']."</td>
    <td>".$row['joined_on']."</td>
    <td>
    <a href='update.html?id=".$row['studentID']."'>Edit</a> | 
    <a href='delete_student.php?id=".$row['studentID']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
    </td>
    </tr>";
}
echo "</table>";

$conn->close();
?>

