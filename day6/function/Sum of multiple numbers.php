<?php
function totalSum(...$numbers) {
    $total = 0;
    foreach ($numbers as $num) {
        $total += $num;
    }
    echo "Sum = $total <br>";
}

totalSum(1, 2, 3);
totalSum(10, 20, 30, 40);
totalSum(5, 5, 5, 5, 5);
?>