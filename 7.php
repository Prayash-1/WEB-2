<!DOCTYPE html>
<html>
<body>
<form method="post">
    Wins: <input type="number" name="wins" min="0" required><br>
    Draws: <input type="number" name="draws" min="0" required><br>
    Losses: <input type="number" name="losses" min="0" required><br>
    <input type="submit" name="submit" value="Get Score">
</form>

<?php
if (isset($_POST['submit'])) {
    $winCount = (int) $_POST['wins'];
    $drawCount = (int) $_POST['draws'];
    $lossCount = (int) $_POST['losses'];

    if ($winCount < 0 || $drawCount < 0 || $lossCount < 0) {
        echo "No negative numbers allowed.";
    } else {
        $totalMatches = $winCount + $drawCount + $lossCount;
        $score = $winCount * 3 + $drawCount;
        echo "Matches Played: $totalMatches<br>Points Earned: $score";
    }
}
?>
</body>
</html>