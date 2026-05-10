<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Circle Calculator</title>
</head>
<body>

<form method="post">
    <label>Radius:</label>
    <input type="number" name="radius" step="0.01">
    <br><br>
    <input type="submit" value="Calculate">
</form>


</body>
</html>



<?php
if(isset($_POST['radius'])) {

    $radius = $_POST['radius'];

    $circumference = 2 * pi() * $radius;
    $area = pi() * $radius * $radius;

    echo "<br><br>";
    echo "Circumference: " . round($circumference, 2) . " cm<br>";
    echo "Area: " . round($area, 2) . " cm²";
}
?>