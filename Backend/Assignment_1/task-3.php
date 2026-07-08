<?php

function sumArray($arr)
{
    $sum = 0;
    foreach ($arr as $value) {
        $sum += $value;
    }
    return $sum;
}

$numbers = [1, 2, 3, 4, 5];
echo "Sum: " . sumArray($numbers) ;

