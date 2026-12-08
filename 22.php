<!DOCTYPE html>
<html>
<body>
<form method="post">
    Principal: <input type="number" name="p" min="0" step="any" required><br>
    Rate: <input type="number" name="r" min="0" step="any" required><br>
    Time (years): <input type="number" name="t" min="0" step="any" required><br>
    <input type="submit" name="submit">
</form>

<?php
if (isset($_POST['submit'])) {
    $principal = (float) $_POST['p'];
    $rate = (float) $_POST['r'];
    $years = (float) $_POST['t'];

    if ($principal < 0 || $rate < 0 || $years < 0) {
        echo "Negative values are not allowed.";
    } else {
        $interest = ($principal * $rate * $years) / 100;
        $total = $principal + $interest;
        echo "Interest: $interest<br>Final Amount: $total";
    }
}
?>
</body>
</html>