<?php
$capital = array(
    "usa" => "washington D.C",
    "Nepal" => "KTM",
    "India" => "New Delhi"
);
array_shift($capital);
foreach ($capital  as $key => $value) {
    echo "{$key} = {$value} <br>";
}
