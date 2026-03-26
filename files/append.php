<?php

$file = "demo.txt";
// Open file in append mode
$fptr = fopen($file, "a");

// Check if file opened successfully
if(!$fptr){
    die("Unable to open file");
}

// Append data
fwrite($fptr, "\nThis is a new appended line.");

// Close file
fclose($fptr);

echo "Data appended successfully!<br>";

// Show updated content
echo "<h3>Updated File Content:</h3>";
echo nl2br(file_get_contents($file));

?>