<?php


function findMax($arr) {
    $max = $arr[0];
    foreach ($arr as $value) {
        if ($value > $max) {
            $max = $value;
        }
    }
    return $max;
}

$numberList = [5, 4, 9, 3, 1, 7, 5, 8, 6];
echo "Maximum value in the array {5,4,9,3,1,7,5,8,6} : " . findMax($numberList) ;

