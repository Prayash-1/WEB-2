<?php
function getValue($arr, $index)
{
    if (isset($arr[$index])) {
        return $arr[$index];
    } else {
        return "Invalid index";
    }
}

$cars = array("BMW", "Audi", "Tesla");

echo getValue($cars, 1);
?>