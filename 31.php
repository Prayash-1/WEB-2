<?php
$classA = ["Aarav", "Pooja", "Bikram", "Anita"];
$classB = ["Bikram", "Anita", "Roshan", "Sabina"];

echo "Class A: ";
print_r($classA);

echo "<br>Class B: ";
print_r($classB);

echo "<br>Combined: ";
print_r(array_merge($classA, $classB));

echo "<br>Common students: ";
print_r(array_intersect($classA, $classB));

echo "<br>Only in Class A: ";
print_r(array_diff($classA, $classB));
?>