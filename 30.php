<?php
$scores = [78, 84, 62, 92, 58, 86, 74, 96, 68, 82];

echo "Scores: ";
print_r($scores);

echo "<br>Total: " . array_sum($scores);
echo "<br>Average: " . array_sum($scores) / count($scores);
echo "<br>Highest: " . max($scores);
echo "<br>Lowest: " . min($scores);
echo "<br>Number of students: " . count($scores);

sort($scores);
echo "<br>Ascending: ";
print_r($scores);

rsort($scores);
echo "<br>Descending: ";
print_r($scores);
?>