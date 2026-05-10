<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if </title>
</head>

<body>
    <form action="threenumber.php" method="post">
        <label for="num">num 1 :</label>
        <input type="number" name="num1" placeholder="Please enter your num 1">
        <br><br> <label for="num">num 2 :</label>
        <input type="number" name="num2" placeholder="Please enter your num 2">
        <br><br> <label for="num">num 3 :</label>
        <input type="number" name="num3" placeholder="Please enter your num 3">
        <br><br>
        <input type="submit" value="save" name="save">
    </form>
</body>

</html>



<?php
if(isset($_POST['save'])) {
    
}



?>