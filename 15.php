<?php
function calSum($a, $b)
{
    if ($a == $b) {
        return 3 * ($a + $b);
    } else {
        return $a + $b;
    }
}

echo calSum(6,6);
?>