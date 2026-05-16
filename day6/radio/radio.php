<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>radio</title>
</head>

<body>
    <h2 style="text-align: center;">Radio Station</h2>
    <form action="radio.php" method="post">
        <input type="radio" name="gendar" value="male">
        <label> male</label><br>
        <input type="radio" name="gendar" value="female">
        <label> female</label><br>
        <input type="radio" name="gendar" value="other">
        <label> other </label><br>
        <input type="submit" name="save" value="Save">
    </form>
</body>
</html>

<?php
if(isset($_POST['save'])){
    if(!isset($_POST['gendar'])){
        echo "Please select your gendar first";

        exit();
    }
    $gendar = $_POST['gendar'];
    echo "You are a $gendar";
}

?>