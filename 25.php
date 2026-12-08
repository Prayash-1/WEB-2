<?php
$nums = [55, 15, 35, 25];

echo "Original array: ";
print_r($nums);

echo "<br>Total elements: " . count($nums);
echo "<br>Search 35: ";
var_dump(in_array(35, $nums));
echo "<br>Index of 35: " . array_search(35, $nums);

sort($nums);
echo "<br>Ascending order: ";
print_r($nums);

rsort($nums);
echo "<br>Descending order: ";
print_r($nums);

array_push($nums, 65);
echo "<br>After adding 65: ";
print_r($nums);

array_pop($nums);
echo "<br>After removing last element: ";
print_r($nums);

echo "<br>Sum: " . array_sum($nums);
echo "<br>Reversed array: ";
print_r(array_reverse($nums));
?>