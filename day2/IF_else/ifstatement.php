<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if </title>
</head>

<body>
    <form action="ifstatement.php" method="post">
        <label for="num">num :</label>
        <input type="number" name="num" placeholder="Please enter your num">
        <br><br>
        <input type="submit" value="save">
    </form>
</body>

</html>


<?php
if (isset($_POST['num'])) {

    $num = $_POST['num'];
    if ($num == 0) {
        echo " number is Zero";
    }
    elseif($num>0){
        echo " number is is positive";
    }
    else{
        echo "number is negative";
    }
}

?>