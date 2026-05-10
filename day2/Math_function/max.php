<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Round Method</title>
</head>

<body>

    <form action="" method="post">
        <label for="x">X: </label>
        <input type="number" name="x">
        <br><br>
        <label for="y">Y: </label>
        <input type="number" name="y">
        <br><br>
        <label for="z">Z: </label>
        <input type="number" name="z">
        <br><br>
        <input type="submit" value="Save">
    </form>

    <?php

    $x = $_POST['x'];
    $y = $_POST['y'];
    $z = $_POST['z'];
    echo "<br>";
    echo max($x, $y, $z);

    ?>

</body>

</html>