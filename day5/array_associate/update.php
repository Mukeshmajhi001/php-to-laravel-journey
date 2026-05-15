<?php
$capital = array(
    "usa" => "washington D.C",
    "Nepal" => "KTM",
    "India" => "Delhi"
);
$capital['India'] = "New delhi" ;
foreach ($capital  as $key => $value) {
    echo "{$key} = {$value} <br>";
}
