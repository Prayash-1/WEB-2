<?php
function cklength($a, $b)
{
    if (strlen($a) == strlen($b)) {
        return true;
    } else {
        return false;
    }
}

var_dump(cklength("Ram", "Sita"));
?>