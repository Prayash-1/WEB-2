<?php
$conn = mysqli_connect("localhost", "root", "", "college");
if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['add'])) {
    $table = $_POST['table'];

    if ($table == "courses") {
        $title = $_POST['title'];
        $duration = $_POST['duration'];
        $status = $_POST['status'];
        $sql = "INSERT INTO courses (title, duration, status) VALUES ('$title', '$duration', '$status')";
    } else {
        $name = $_POST['name'];
        $course = $_POST['course_id'];
        $fee = $_POST['fee'];
        $roll = $_POST['rollno'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $dob = $_POST['dob'];
        $status = $_POST['status'];
        $sql = "INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status) VALUES ('$name', '$course', '$fee', '$roll', '$phone', '$address', '$dob', '$status')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully.<br>";
    }
}

if (isset($_POST['update_course'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    mysqli_query($conn, "UPDATE courses SET title='$title', duration='$duration' WHERE id='$id'");
    echo "Course updated.<br>";
}

if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fee = $_POST['fee'];
    mysqli_query($conn, "UPDATE students SET name='$name', fee='$fee' WHERE id='$id'");
    echo "Student updated.<br>";
}

if (isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];
    if (mysqli_query($conn, "DELETE FROM courses WHERE id='$id'")) {
        echo "Course deleted.";
    } else {
        echo "Cannot delete course with existing students.";
    }
}

if (isset($_GET['delete_student'])) {
    $id = $_GET['delete_student'];
    mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
    echo "Student deleted.";
}
?>

<form method="post">
    <select name="table">
        <option value="courses">Courses</option>
        <option value="students">Students</option>
    </select>
    <input name="name" placeholder="Student name">
    <input name="title" placeholder="Course title">
    <input name="duration" placeholder="Duration">
    <input type="number" name="course_id" placeholder="Course ID">
    <input type="number" name="fee" placeholder="Fee">
    <input name="rollno" placeholder="Roll No">
    <input name="phone" placeholder="Phone">
    <input name="address" placeholder="Address">
    <input type="date" name="dob">
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>
    <input type="submit" name="add" value="Add Record">
</form>

<?php
$result = mysqli_query($conn, "SELECT * FROM courses");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " - " . $row['title'] . " - " . $row['duration'] . " <a href='?delete_course=" . $row['id'] . "'>Delete</a><br>";
}

$sql = "SELECT students.*, courses.title FROM students LEFT JOIN courses ON students.course_id = courses.id";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " - " . $row['name'] . " - " . $row['title'] . " - " . $row['fee'] . " <a href='?delete_student=" . $row['id'] . "'>Delete</a><br>";
}

mysqli_close($conn);
?>