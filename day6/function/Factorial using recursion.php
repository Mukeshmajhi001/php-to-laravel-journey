<?php
function factorial($n) {
    if ($n == 0 || $n == 1) {
        return 1;
    }
    return $n * factorial($n - 1);
}

echo "5! = " . factorial(5) . "\n";
echo "6! = " . factorial(6) . "\n";
echo "0! = " . factorial(0) . "\n";
?>