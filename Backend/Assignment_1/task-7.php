<?php


function countRepeate($arr, $target) {
    $count = 0;
    foreach ($arr as $value) {
        if ($value == $target) {
            $count++;
        }
    }
    return $count;
}

$repeatedMovies = ["avatar", "Prestige", "avatar", "Prestige"];
$targetMovie    = "avatar";
echo "Movie {$targetMovie} repeated : " . countRepeate($repeatedMovies, $targetMovie) ;

