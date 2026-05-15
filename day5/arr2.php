<?php
// session start optional (not required here)

// initialize empty array
$data = array();

// when form submitted
if(isset($_POST['submit'])) {

    // user input
    $data["name"] = $_POST["name"];
    $data["age"]  = $_POST["age"];
    $data["city"] = $_POST["city"];

    // add new pair
    $data["country"] = $_POST["country"];

    // update example
    $data["city"] = strtoupper($data["city"]);

    echo "<h3>Original / Updated Array:</h3>";
    print_r($data);

    echo "<h3>Loop Output:</h3>";
    foreach($data as $key => $value) {
        echo $key . " => " . $value . "<br>";
    }

    echo "<h3>Keys:</h3>";
    print_r(array_keys($data));

    echo "<h3>Values:</h3>";
    print_r(array_values($data));

    echo "<h3>Array Reverse:</h3>";
    print_r(array_reverse($data));

    echo "<h3>Array Flip:</h3>";
    print_r(array_flip($data));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Associative Array Form</title>
</head>
<body>

<h2>Enter Student Data</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    City: <input type="text" name="city" required><br><br>
    Country: <input type="text" name="country" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

</body>
</html>