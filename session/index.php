<?php
require_once "config.php";
session_start();
$_SESSION["username"]="Devansh";
// session_unset();
// session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Session</h1>
    <p>Session is a way to store information (in variables) to be used across multiple pages. Unlike a cookie, the information is not stored on the users computer.</p>
    <p>Session variables hold information about one single user, and are available to all pages in one application.</p>
    <p>Session variables are stored on the server.</p>
    <p>To start a session, use the session_start() function. This function must be the very first thing in your document. Before any HTML tags.</p>
    <p>>After starting a session, you can store information in session variables by using the $_SESSION superglobal array. Session variables are set like normal variables, except they are stored in the $_SESSION superglobal array.</p>
    <p>To access session variables, simply use the $_SESSION superglobal array. Session variables last until the user closes the browser.</p>   
    <?php
    echo "Username is: " . $_SESSION["username"];
    ?>
</body>
</html>