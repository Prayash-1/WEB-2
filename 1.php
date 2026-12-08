<?php
$studentName = "Sita";
$age = 21;
$itemFee = 149.75;
$marriage = true;
$shades = ["Green", "Yellow"];
$emptyVal = null;

echo $studentName . "<br>";
print $age . "<br>";

print_r($shades);
echo "<br>";

var_dump($itemFee);
echo "<br>";

echo gettype($studentName) . ", " . gettype($marriage) . ", " . gettype($emptyVal);
?>