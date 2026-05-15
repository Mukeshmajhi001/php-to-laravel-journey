<?php
echo "<h2>Associative Array Examples</h2>";

// 1. Associative Array create
$student = array(
    "name" => "Ali",
    "age" => 20,
    "city" => "Kathmandu"
);

echo "<h3>Original Array:</h3>";
print_r($student);

// 2. Add new key-value pair
$student["grade"] = "A";

echo "<h3>After Adding New Pair:</h3>";
print_r($student);

// 3. Update array value
$student["city"] = "Lalitpur";

echo "<h3>After Update:</h3>";
print_r($student);

// 4. array_pop() - last element remove (works on indexed array better, demo here)
$colors = array("red", "green", "blue");
array_pop($colors);

echo "<h3>After array_pop:</h3>";
print_r($colors);

// 5. array_shift() - first element remove
array_shift($colors);

echo "<h3>After array_shift:</h3>";
print_r($colors);

// 6. array_keys()
$keys = array_keys($student);

echo "<h3>Array Keys:</h3>";
print_r($keys);

// 7. array_values()
$values = array_values($student);

echo "<h3>Array Values:</h3>";
print_r($values);

// 8. array_flip()
$flipped = array_flip($student);

echo "<h3>Array Flip:</h3>";
print_r($flipped);

// 9. array_reverse()
$reversed = array_reverse($student);

echo "<h3>Array Reverse:</h3>";
print_r($reversed);

// 10. Loop through associative array
echo "<h3>Loop Output:</h3>";
foreach($student as $key => $value) {
    echo $key . " = " . $value . "<br>";
}

// 11. Update using loop condition
foreach($student as $key => $value) {
    if($key == "age") {
        $student[$key] = 25;
    }
}

echo "<h3>After Loop Update (age changed):</h3>";
print_r($student);

?>