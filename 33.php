<?php
$students = ["Aarav", "Pooja", "Bikram", "Anita", "Roshan",
             "Sabina", "Dipesh", "Kabita", "Prakash", "Manisha"];

echo "Original: ";
print_r($students);

echo "<br>Selected students: ";
print_r(array_slice($students, 2, 3));

$copy = $students;
array_splice($copy, 2, 2);
echo "<br>After removing 2 elements: ";
print_r($copy);

$copy = $students;
array_splice($copy, 2, 2, ["Nisha", "Sujit"]);
echo "<br>After replacing elements: ";
print_r($copy);
?>