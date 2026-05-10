<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>abs method </title>
</head>
<body>
    <form action="abs.php" method="post">
        <label for="x">X: </label>
        <input type="number" name="x">
<br><br>
        <input type="submit" value="save">
    </form>
</body>
</html>


<?php 
$x = $_POST['x'];
echo "<br>";
echo abs($x)

?>