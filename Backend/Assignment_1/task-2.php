<?php



function calcNumbers($num1, $num2) {
    $product  = $num1 * $num2;
    $diff     = $num1 - $num2;
    $division = ($num2 != 0) ? $num1 / $num2 : "Undefined (division by zero)";

    echo "Product: $product<br>";
    echo "Difference: $diff<br>";
    echo "Division: $division<br>";
}

calcNumbers(10, 5);


