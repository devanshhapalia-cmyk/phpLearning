<?php
session_start();
// unset($_SESSION["username"]);
// session_unset();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "Username is: " . $_SESSION["username"];
    ?>
</body>
</html>