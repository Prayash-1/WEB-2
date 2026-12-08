<form method="post">
    ID: <input name="roll" required><br>
    Full Name: <input name="name" required><br>
    Program: <input name="course" required><br>

    <select name="action">
        <option value="add">Add</option>
        <option value="display">Display</option>
        <option value="search">Search</option>
        <option value="update">Update</option>
        <option value="delete">Delete</option>
    </select>
    <input type="submit" name="submit" value="Go">
</form>

<?php
$csvPath = "learners.csv";

if (isset($_POST['submit'])) {
    $stuId = $_POST['roll'];
    $stuName = $_POST['name'];
    $stuProg = $_POST['course'];
    $mode = $_POST['action'];

    $lines = file_exists($csvPath) ? file($csvPath) : [];

    if ($mode == "add") {
        $fp = fopen($csvPath, "a");
        fputcsv($fp, [$stuId, $stuName, $stuProg]);
        fclose($fp);
        echo "Record added successfully.";
    }

    elseif ($mode == "display") {
        foreach ($lines as $line) {
            echo htmlspecialchars($line) . "<br>";
        }
    }

    elseif ($mode == "search") {
        $matched = false;
        foreach ($lines as $line) {
            $cols = str_getcsv($line);
            if ($cols[0] == $stuId) {
                echo htmlspecialchars($line);
                $matched = true;
            }
        }
        if (!$matched) echo "Record not found.";
    }

    elseif ($mode == "update") {
        $buffer = "";
        foreach ($lines as $line) {
            $cols = str_getcsv($line);
            if ($cols[0] == $stuId) {
                $line = implode(",", [$stuId, $stuName, $stuProg]) . "\n";
            }
            $buffer .= $line;
        }
        file_put_contents($csvPath, $buffer);
        echo "Record updated.";
    }

    elseif ($mode == "delete") {
        $buffer = "";
        foreach ($lines as $line) {
            $cols = str_getcsv($line);
            if ($cols[0] != $stuId) $buffer .= $line;
        }
        file_put_contents($csvPath, $buffer);
        echo "Record deleted.";
    }
}
?>