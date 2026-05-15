<?php
$conn = new mysqli("localhost", "root", "", "schoolDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['keyword'])) {

    $keyword = $_POST['keyword'];

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $sql = "SELECT * FROM Students 
            WHERE firstname LIKE '%$keyword%' 
               OR lastname LIKE '%$keyword%'";
    $result = $conn->query($sql);

    echo "<h2>Search Results for '$keyword'</h2>";

    if ($result->num_rows > 0) {

        echo "<table border='1' cellpadding='5' cellspacing='0'>
        <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Roll No</th>
        <th>Grade</th>
        <th>Marks</th>
        <th>Class</th>
        <th>City</th>
        <th>Joined On</th>
        </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
            <td>".$row['studentID']."</td>
            <td>".$row['firstname']." ".$row['lastname']."</td>
            <td>".$row['email']."</td>
            <td>".$row['roll_no']."</td>
            <td>".$row['grade']."</td>
            <td>".$row['marks']."</td>
            <td>".$row['class']."</td>
            <td>".$row['city']."</td>
            <td>".$row['joined_on']."</td>
            </tr>";
        }

        echo "</table>";

    } else {
        echo "No students found.";
    }
}

$conn->close();
?>

