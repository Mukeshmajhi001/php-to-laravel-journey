<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2 style="text-align: center;"> For loop</h2>

    <form action="forloop.php" method="post">
        <label for="text"> enter word to repeat</label>
        <input type="text" name="txt" required>
        <br>
        <label for="number">Enter repeat number </label>
        <input type="number" name="num" required>
        <br><br>
        <input type="submit" name="save" value="save">
    </form>
</body>

</html>



<?php
if (isset($_POST['save'])) {
    $txt = $_POST['txt'];
    $num = $_POST['num'];



    for ($i = 0; $i < $num; $i++) {
        echo "{$i}.  \t {$txt}<br>";
    }
}





?>