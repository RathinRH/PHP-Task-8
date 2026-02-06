<?php

$mark1 = 28;
$mark2 = 67;
$mark3 = 95;

function checkResult($mark) {
    if ($mark > 90) {
        return "Good";
    } elseif ($mark > 35 && $mark < 70) {
        return "Average";
    } else {
        return "Fail";
    }
}

echo "Mark 1 ($mark1): " . checkResult($mark1) . "<br>";
echo "Mark 2 ($mark2): " . checkResult($mark2) . "<br>";
echo "Mark 3 ($mark3): " . checkResult($mark3) . "<br>";

?>
