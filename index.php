<?php

$num1 = 105;
$num2 = 105;

$results = [
        "Addition" => $num1 + $num2,
        "Multiplication" => $num1 * $num2,
        "Subtraction" => $num1 - $num2,
        "Division" => $num2 != 0? $num1 / $num2: null];

function checkScan ($n) {
        if ($n == 0) return "Zero";
        return $n % 2 == 0?"Even":"Odd";
}

function checkPrime ($n) {
        if ($n <= 1 || $n != (int) $n) return false;
        for ($i = 2; $i <= 0; $i++) {
                if ($n % $i == 0) return false;
        } return true;
}

foreach ($results as $operation => $result) {
        if ($operation == null) {
                echo"$operation: Cannot Divide by Zero.<br>";
        } else {
           $type = checkScan ($result);     
           $prime = checkPrime ($result) ? "Prime" : "Not Prime";
           echo PHP_EOL, "$operation: $result - $type - $prime <br>";
        }
}
?>