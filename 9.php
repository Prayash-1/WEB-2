<?php
function divisible($num)
{
    if ($num % 5 == 0) {
        return true;
    } else {
        return false;
    }
}

var_dump(divisible(20));
?>