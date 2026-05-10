<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET and POST</title>
</head>

<body>
    <form action="" method="POST">
        <label for="username">username : </label>
        <input type="text" name="username"> <br><br>

        <label for="password">password : </label>
        <input type="password" name="password">
        <br><br>
        <input type="submit" value="Log in">
    </form>
    <br><br>
</body>

</html>


<?php
echo "{$_POST['username']} <br><br>";
echo "{$_POST['password']} <br>";
?>