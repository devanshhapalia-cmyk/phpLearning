<?php

// File name
$file = "demo.txt";

// Open file in WRITE mode ("w")
// "w" will:
// 1. Create the file if it does not exist
// 2. Erase all existing content if it exists
$fptr = fopen($file, "w");

// Check if file opened successfully
if(!$fptr){
    // Stop execution if file cannot be opened
    die("Unable to open file");
}

// Write data into the file
// NOTE: Old content will be deleted because of "w" mode
fwrite($fptr, "This is fresh content written using write mode.\n");
fwrite($fptr, "Previous data has been removed.");

// Close the file after writing
fclose($fptr);

// Success message
echo "File written successfully!<br>";

// Display updated file content
echo "<h3>Updated File Content:</h3>";
echo nl2br(file_get_contents($file));

?>