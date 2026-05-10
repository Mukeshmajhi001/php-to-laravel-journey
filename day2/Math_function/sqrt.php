<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Round Method</title>
</head>
<body>

<form action="" method="post">
    <label for="sqrt">sqrt: </label>
    <input type="number" name="sqrt" step="0.01">
    <br><br>
    <input type="submit" value="Save">
</form>

<?php 

    $sqrt = $_POST['sqrt'];
    echo "<br>";
    echo sqrt($sqrt);

?>

</body>
</html>