<?php
$foods = array("apple","orange","banana","coconut","mango");
array_pop($foods); // Remove the last element (mango)
foreach($foods as $food){
    echo $food . "<br>";
}
?>