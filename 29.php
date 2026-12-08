<?php
$names = ["Aarav", "Pooja", "Bikram", "Anita", "Roshan",
          "Sabina", "Dipesh", "Kabita", "Prakash", "Aarav"];

echo "Original: ";
print_r($names);

echo "<br>Count: " . count($names);
echo "<br>Search Aarav: ";
var_dump(in_array("Aarav", $names));

$sorted = $names;
sort($sorted);
echo "<br>Ascending: ";
print_r($sorted);

rsort($sorted);
echo "<br>Descending: ";
print_r($sorted);

echo "<br>Reversed: ";
print_r(array_reverse($names));

array_push($names, "Manisha");
echo "<br>After adding: ";
print_r($names);

array_pop($names);
echo "<br>After removing last: ";
print_r($names);

$names = array_unique($names);
echo "<br>After removing duplicates: ";
print_r($names);
?>