<?php
$capital = array(
    "usa" => "washington D.C",
    "Nepal" => "KTM",
    "India" => "Delhi"
);
$capital['Canada'] = "Ottawa" ;
foreach ($capital  as $key => $value) {
    echo "{$key} = {$value} <br>";
}
