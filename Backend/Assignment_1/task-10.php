<?php


$unorderedNumbers = [6, 4, 9, 3, 12, 8, 7];
$count = count($unorderedNumbers);

for ($i = 0; $i < $count - 1; $i++) {
    $minIndex = $i;

    for ($j = $i + 1; $j < $count; $j++) {
        if ($unorderedNumbers[$j] < $unorderedNumbers[$minIndex]) {
            $minIndex = $j;
        }
    }

    if ($minIndex != $i) {
        $temp = $unorderedNumbers[$i];
        $unorderedNumbers[$i] = $unorderedNumbers[$minIndex];
        $unorderedNumbers[$minIndex] = $temp;
    }
}

echo " Array after sorting is : " . implode(" ", $unorderedNumbers) ;
