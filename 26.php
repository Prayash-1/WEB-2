<form method="post">
    Sentence:
    <input type="text" name="sentence" required>
    <br>
    Find word:
    <input type="text" name="search" required>
    <br>
    Replace with:
    <input type="text" name="replace" required>
    <br>
    <input type="submit" name="submit" value="Run">
</form>

<?php
if (isset($_POST['submit'])) {
    $inputText = $_POST['sentence'];
    $targetWord = $_POST['search'];
    $swapWord = $_POST['replace'];

    echo "Char count: " . strlen($inputText) . "<br>";
    echo "Word count: " . str_word_count($inputText) . "<br>";
    echo "UPPER: " . strtoupper($inputText) . "<br>";
    echo "lower: " . strtolower($inputText) . "<br>";
    echo "Reverse: " . strrev($inputText) . "<br>";
    echo "Trimmed: " . trim($inputText) . "<br>";

    $foundAt = strpos($inputText, $targetWord);
    echo "Index: " . ($foundAt === false ? "Not found" : $foundAt) . "<br>";
    echo "Updated: " . str_replace($targetWord, $swapWord, $inputText);
}
?>