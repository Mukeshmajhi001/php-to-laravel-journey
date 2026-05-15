<?php
$capital = array(
    "usa" => "washington D.C",
    "Nepal" => "KTM",
    "India" => "New delhi"
);

array_pop($capital);
foreach ($capital  as $key => $value) {
    echo "{$key} = {$value} <br>";
}
