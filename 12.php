<?php
function Index($arr, $str)
{
    $index = array_search($str, $arr);

    if ($index !== false) {
        return $index;
    } else {
        return "String not found";
    }
}

$colors = array("Yellow", "Blue", "Pink");

echo Index($colors, "Blue");
?>