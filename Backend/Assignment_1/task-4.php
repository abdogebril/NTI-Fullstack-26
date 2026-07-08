<?php

$movieTitles = ["Fast", "Predestination", "Persuit", "Prestige"];
$searchTerm  = "avatar";

foreach ($movieTitles as $title) {
    if (strtolower($title) == strtolower($searchTerm)) {
        $found = "yes";
        break;
    } else {
        $found = "No";
    }
}

echo $found ;

