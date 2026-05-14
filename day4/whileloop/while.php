<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label for="number">Enter a number:</label>
        <input type="number" id="number" name="number">
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $number = $_POST['number'];
    $i = 1;
    while ($i <= $number) {
        echo "<div class='box'>Number: $i</div>";
        $i++;
    }
}
?>