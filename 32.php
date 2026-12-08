<?php
$scores = [
    "Aarav" => 78,
    "Pooja" => 92,
    "Bikram" => 68,
    "Anita" => 86
];

echo "Keys: ";
print_r(array_keys($scores));

echo "<br>Values: ";
print_r(array_values($scores));

echo "<br>Search Pooja: ";
var_dump(array_key_exists("Pooja", $scores));

$sorted = $scores;
ksort($sorted);
echo "<br>Name ascending: ";
print_r($sorted);

$sorted = $scores;
krsort($sorted);
echo "<br>Name descending: ";
print_r($sorted);

$sorted = $scores;
asort($sorted);
echo "<br>Marks ascending: ";
print_r($sorted);

$sorted = $scores;
arsort($sorted);
echo "<br>Marks descending: ";
print_r($sorted);
?>