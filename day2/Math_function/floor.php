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
        <input type="number" name="x" step="0.01">
        <br><br>
        <input type="submit" value="Save">
    </form>

    <?php

    $x = $_POST['x'];
    echo "<br>";
    echo floor($x);

    ?>

</body>

</html>