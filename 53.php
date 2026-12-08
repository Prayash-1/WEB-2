<?php
error_reporting(E_ERROR);
$errors = [];
$msg = "";

try {
    $db = new mysqli('localhost', 'root', '', 'college');
    if ($db->connect_errno != 0) {
        throw new Exception('Database connection error');
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullName = trim($_POST['name'] ?? '');
        $stuRank = trim($_POST['rank'] ?? '');
        $stuStatus = trim($_POST['status'] ?? 'Active');

        if ($fullName === '') {
            $errors['name'] = "Student name is required.";
        }
        if ($stuRank === '') {
            $errors['rank'] = "Rank is required.";
        } elseif (!is_numeric($stuRank) || (int)$stuRank < 1) {
            $errors['rank'] = "Rank must be a number greater than 0.";
        }

        if (count($errors) === 0) {
            if (isset($_POST['add'])) {
                $db->query("INSERT INTO students(name, rank, status, created_by) VALUES ('$fullName', $stuRank, '$stuStatus', 'Admin')");
                $msg = ($db->affected_rows == 1) ? "Student added successfully." : throw new Exception('Insert error');
            } elseif (isset($_POST['update'])) {
                $recId = (int)($_POST['id'] ?? 0);
                $db->query("UPDATE students SET name='$fullName', rank=$stuRank, status='$stuStatus', updated_by='Admin' WHERE id=$recId");
                $msg = "Record updated.";
            }
        }
    }

    if (isset($_GET['delete'])) {
        $delId = (int)$_GET['delete'];
        $db->query("DELETE FROM students WHERE id=$delId");
        $msg = ($db->affected_rows == 1) ? "Record deleted." : "Record not found.";
    }

    $res = $db->query("SELECT * FROM students");
    $records = [];
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $records[] = $row;
        }
    }
    $db->close();
} catch (Exception $ex) {
    die($ex->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Manager</title>
</head>
<body>

<h3>Add Student</h3>
<?php if ($msg !== '') echo "<p>$msg</p>"; ?>
<?php if (!empty($errors)) echo "<p>" . implode("<br>", $errors) . "</p>"; ?>

<form method="post">
    Name: <input name="name" value="<?= htmlspecialchars($fullName ?? '') ?>" required><br>
    Rank: <input type="number" name="rank" min="1" value="<?= htmlspecialchars($stuRank ?? '') ?>" required><br>
    Status:
    <select name="status">
        <option value="Active" <?= (($stuStatus ?? '') === 'Active') ? 'selected' : '' ?>>Active</option>
        <option value="Inactive" <?= (($stuStatus ?? '') === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
    </select><br>
    <input type="submit" name="add" value="Add Student">
</form>

<h3>Student Records</h3>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Rank</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php foreach ($records as $rec) { ?>
<tr>
    <td><?= $rec['id'] ?></td>
    <td><?= htmlspecialchars($rec['name']) ?></td>
    <td><?= $rec['rank'] ?></td>
    <td><?= htmlspecialchars($rec['status']) ?></td>
    <td><a href="?delete=<?= $rec['id'] ?>">Delete</a></td>
</tr>
<?php } ?>
</table>

</body>
</html>