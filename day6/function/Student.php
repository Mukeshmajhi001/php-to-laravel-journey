<?php
function getGrade($marks, $name = "Student") {
    if ($marks >= 90)       $grade = "A+";
    elseif ($marks >= 75)   $grade = "A";
    elseif ($marks >= 60)   $grade = "B";
    elseif ($marks >= 45)   $grade = "C";
    else                    $grade = "Fail";

    echo "$name got $grade (Marks: $marks)<br>";
}

getGrade(95, "Mukesh");
getGrade(72, "Aarav");
getGrade(40);
?>