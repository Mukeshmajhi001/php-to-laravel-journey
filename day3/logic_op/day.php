<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .hro{
    background-color: red;
    color: white;
    padding: 10px;
}
    </style>
</head>

<body>
    <h2>enter day number </h2>
    <form action="day.php" method="post">

        <label for="number">Enter day number </label>
        <input type="number" name="num">


        <input type="submit" name="save" value="save">
    </form>
    <hr>
    <hr>
<?php

if (isset($_POST['save'])) {

    $num = $_POST['num'];

    switch ($num) {

        case '1':
            echo "Sunday";
            break;

        case '2':
            echo "Monday";
            break;

        case '3':
            echo "Tuesday";
            break;

        case '4':
            echo "Wednesday";
            break;

        case '5':
            echo "Thursday";
            break;

        case '6':
            echo "Friday";
            break;

        case '7':
            echo "Saturday";
            break;

        default:
            echo "<div class='hro'>
                    Invalid number please enter a valid number (1 to 7).
                  </div>";
    }
 }

?>
</div>



</body>

</html>

