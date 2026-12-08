<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if (!$conn) {
    die("Connection failed");
}

$result = mysqli_query($conn, "SELECT * FROM student_marks");

echo "<table><tr><th>Roll No</th><th>Name</th><th>PHP</th><th>DBMS</th><th>OS</th><th>WEB</th><th>Total</th><th>Percentage</th><th>Grade</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $marks = [$row['php'], $row['dbms'], $row['os'], $row['web']];
    $total = array_sum($marks);
    $percentage = ($total / 400) * 100;

    if ($percentage >= 80) {
        $grade = "A";
    } elseif ($percentage >= 70) {
        $grade = "B";
    } elseif ($percentage >= 60) {
        $grade = "C";
    } elseif ($percentage >= 40) {
        $grade = "D";
    } else {
        $grade = "Fail";
    }

    echo "<tr><td>" . $row['rollno'] . "</td><td>" . $row['name'] . "</td><td>" . $row['php'] . "</td><td>" . $row['dbms'] . "</td><td>" . $row['os'] . "</td><td>" . $row['web'] . "</td><td>" . $total . "</td><td>" . $percentage . "%</td><td>" . $grade . "</td></tr>";
}

echo "</table>";

mysqli_close($conn);
?>