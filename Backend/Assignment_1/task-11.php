<?php


$x  = ['a', 'b', 'c', 'd'];
$y = ['c', 'd', 'e', 'f'];

$sharedValues = [];

foreach ($x as $item) {
    foreach ($y as $otherItem) {
        if ($item == $otherItem) {
            $sharedValues[] = $item;
        }
    }
}

echo " Shared values are : " . implode(" - ", $sharedValues) ;