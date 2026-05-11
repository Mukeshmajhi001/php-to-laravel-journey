<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>enter your Grade </h2>
    <form action="switch.php" method="post">
        <label for="grade">Enter your grade:</label>
        <input type="text" name="grade">
        <input type="submit" name="save" value="save">
    </form>
    <hr>
    <hr>
</body>

</html>

<?php
if (isset($_POST['save'])) {
    $grade = strtolower($_POST['grade']);

    switch ($grade) {
        case 'a':
        case 'a+':
            echo "Excellent!";
            break;
        case 'b':
            echo "Good job!";
            break;
        case 'c':
            echo "You passed.";
            break;
        default:
            echo "Invalid grade.";
    }
}




?>