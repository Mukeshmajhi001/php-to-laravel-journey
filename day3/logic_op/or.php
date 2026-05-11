<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>largest </title>
</head>

<body>
    <form action="or.php" method="post">
        <label for="v">vowel: </label>
        <input type="text" name="v" required>

        <br><br>
        <input type="submit" value="save" name="save">
    </form>
</body>

</html>
<?php
if (isset($_POST['save'])) {
    $v = strtolower($_POST['v']);   //
    if ($v == 'a' || $v == 'e' || $v == 'i' || $v == 'o' || $v == 'u') {
        echo "vowel";
    } else {
        echo " no vowel";
    }
}
