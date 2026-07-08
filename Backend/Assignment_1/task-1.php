<?php

function checkAge($age)
{
    if ($age >= 18) {
        echo "Login approved.";

    } else {
        echo "Login not approved.";
    }
  echo "<br>";
}

checkAge(20);

checkAge(15);

