<?php
function calculate($a, $b, $op) {
    if ($op == "add")      return $a + $b;
    if ($op == "sub")      return $a - $b;
    if ($op == "mul")      return $a * $b;
    if ($op == "div")      return $a / $b;
    return "Invalid operator";
}

echo calculate(10, 5, "add") . "\n";
echo calculate(10, 5, "sub") . "\n";
echo calculate(10, 5, "mul") . "\n";
echo calculate(10, 5, "div") . "\n";
?>