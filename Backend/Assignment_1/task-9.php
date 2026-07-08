<?php

$mixedValues = [1, "tariq", 1.5, true, 7, 's', false];

echo "-- foreach --\n";
foreach ($mixedValues as $value) {
    echo (!is_bool($value)) ? "Yes\n" : "No\n";
}

echo "-- while --\n";
$index = 0;
while ($index < count($mixedValues)) {
    echo (!is_bool($mixedValues[$index])) ? "Yes\n" : "No\n";
    $index++;
}


