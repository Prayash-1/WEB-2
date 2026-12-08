<form method="post">
    Age:
    <input type="number" name="age" required>
    <input type="submit" name="submit" value="Verify">
</form>

<?php
if (isset($_POST['submit'])) {
    $userAge = (int) $_POST['age'];

    try {
        if ($userAge < 18) {
            throw new Exception("Access requires age 18 or above.");
        }

        echo "Access granted.";
    }
    catch (Exception $err) {
        echo "Error: " . $err->getMessage();
    }
    finally {
        echo "<br>Check finished.";
    }
}
?>