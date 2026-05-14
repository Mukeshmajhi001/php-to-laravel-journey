<?php
$foods = array("apple", "orange", "banana", "coconut", "mango");
array_shift($foods); // Remove the first element (apple)
foreach ($foods as $food) {
    echo $food . "<br>";
}
?>