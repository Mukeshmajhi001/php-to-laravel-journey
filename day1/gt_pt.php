<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>form</title>
</head>
<body>
    <form action="gt_pt.php" method="post">
        <label for="qty">qty</label>
        <input type="number" name="qty">
        <br><br>
        <input type="submit" value="Total">
        <br><br><br>
    </form>
</body>
</html>

<?php
$price = 45;

$qty = $_POST['qty'];
$total = $price * $qty;
echo " your total amout is {$total} with \${$price}";



?>