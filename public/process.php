<?php
session_start();
require_once __DIR__ . '/../src/calc.php';

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num01 = $_POST['num01'] ?? null;
    $oper  = $_POST['oper'] ?? '+';
    $num02 = $_POST['num02'] ?? null;

    if (!is_numeric($num01) || !is_numeric($num02)) {
        $result = "Please enter valid numbers!";
    } else {
        $result = myCalculator($num01, $oper, $num02);
    }
}
?>
