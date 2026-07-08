<?php

$errorMessage = "";
$totalBefore = null;
$discountValue = null;
$totalAfter = null;
$discountPercent = null;


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST["price"];
    $quantity = $_POST["quantity"];


    if (!is_numeric($price) || !is_numeric($quantity)) {

        $errorMessage = "Please enter numbers only.";

    } elseif ($price <= 0 || $quantity <= 0) {

        $errorMessage = "Values must be greater than zero.";

    } else {

        $totalBefore = $price * $quantity;


        if ($totalBefore < 1000) {
            $discountPercent = 10;
        } else {
            $discountPercent = 15;
        }


        $discountValue = $totalBefore * ($discountPercent / 100);

        $totalAfter = $totalBefore - $discountValue;


        echo "Total before discount: $totalBefore <br>";
        echo "Discount: $discountPercent% <br>";
        echo "Discount value: $discountValue <br>";
        echo "Total after discount: $totalAfter";
    }
}