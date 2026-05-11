<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>largest </title>
</head>

<body>
    <form action="largest.php" method="post">
        <label for="x">X: </label>
        <input type="number" name="x" required>

        <br><br>

        <label for="y">Y: </label>
        <input type="number" name="y" required>

        <br><br>

        <label for="z">Z: </label>
        <input type="number" name="z" required>
        <br><br>
        <input type="submit" value="save" name="save">
    </form>
</body>

</html>
<!-- && -->
<?php
if (isset($_POST['save'])) {
    $x = $_POST['x'];
    $y = $_POST['y'];
    $z = $_POST['z'];

    if ($x > $y && $x > $z) {
        echo "{$x} is greatest number ";
    } elseif ($y > $x && $y > $z) {
        echo "{$y} is greatest number";
    } else {
        echo "{$z} is greatest number";
    }
}




?>