<?php
function addLast($str)
{
    $last = substr($str, -1);
    return $last . $str . $last;
}

echo addLast("Prayash");
?>