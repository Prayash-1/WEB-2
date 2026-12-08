<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['search'])) {
    $course = $_POST['course'];
    $status = $_POST['status'];
    $roll = trim($_POST['roll']);

    $sql = "SELECT students.*, courses.title FROM students LEFT JOIN courses ON students.course_id = courses.id WHERE 1=1";

    if ($course != "") {
        $sql .= " AND students.course_id='$course'";
    }
    if ($status != "") {
        $sql .= " AND students.status='$status'";
    }
    if ($roll != "") {
        $sql .= " AND students.rollno='$roll'";
    }

    $result = mysqli_query($conn, $sql);
}
?>

<form method="post">
    <select name="course">
        <option value="">All Courses</option>
        <?php
        $c = mysqli_query($conn, "SELECT * FROM courses");
        while ($row = mysqli_fetch_assoc($c)) {
            echo "<option value='" . $row['id'] . "'>" . $row['title'] . "</option>";
        }
        ?>
    </select>
    <select name="status">
        <option value="">All</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>
    <input type="text" name="roll" placeholder="Roll Number">
    <input type="submit" name="search" value="Search">
</form>

<?php
if (isset($_POST['search'])) {
    echo "<table><tr><th>ID</th><th>Name</th><th>Course</th><th>Roll</th><th>Status</th></tr>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['title'] . "</td><td>" . $row['rollno'] . "</td><td>" . $row['status'] . "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No records found.</td></tr>";
    }

    echo "</table>";
}

mysqli_close($conn);
?>