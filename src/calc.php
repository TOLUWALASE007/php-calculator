<?php
function myCalculator($num01, $oper, $num02) {
    $sum = match($oper) {
        "+" => $num01 + $num02,
        "-" => $num01 - $num02,
        "*" => $num01 * $num02,
        "/" => $num02 != 0 ? $num01 / $num02 : "Math Error",
        default => "Select operator",
    };
    return $sum;
}
?>
