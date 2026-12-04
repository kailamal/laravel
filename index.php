
<?php

$num1 = 100;
$num2 = 200;

function addition($num1, $num2) { return $num1 + $num2; }
function subtraction($num1, $num2) { return $num1 - $num2; }
function multiplication($num1, $num2) { return $num1 * $num2; }
function division($num1, $num2) { return $num1 / $num2; }

function evenOdd($n) {
    if ($n == 0) return "Zero";
    return ($n % 2 == 0) ? "Even" : "Odd";
}

function prime($n): bool {
    if ($n <= 1 || $n != (int)$n) return false;

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }

    return true;
}

echo "Output:<br><br>";

$results = [
    "Addition" => addition($num1, $num2),
    "Subtraction" => subtraction($num1, $num2),
    "Multiplication" => multiplication($num1, $num2),
    "Division" => division($num1, $num2)
];

foreach ($results as $name => $result) {
    echo "$name: $result - ";

    if ($result != (int)$result) {
        echo "Not a whole number - Not Prime<br>";
    } else {
        echo evenOdd($result);
        echo prime($result) ? " - Prime<br>" : " - Not Prime<br>";
    }
}

echo "<br>Mechaila Malajos";

?>
