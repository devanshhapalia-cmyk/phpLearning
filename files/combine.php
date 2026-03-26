<?php

// ==============================
// FILE HANDLING DEMO (ALL-IN-ONE)
// ==============================

// File path
$file = "demo.txt";

echo "<h2>PHP File Handling Demo</h2>";


// =====================================
// 1. CHECK IF FILE EXISTS
// =====================================
if(file_exists($file)){
    echo "File exists<br>";
} else {
    echo "File does not exist<br>";
}


// =====================================
// 2. CREATE & WRITE FILE ("w" mode)
// =====================================
// "w" = write mode (overwrite)
// - Creates file if not exists
// - Deletes old content if exists
$fptr = fopen($file, "w");

if(!$fptr){
    die("Unable to open file in write mode");
}

fwrite($fptr, "Line 1: Written using write mode\n");
fwrite($fptr, "Line 2: Old content removed\n");

fclose($fptr);
echo "<br>File written using 'w' mode<br>";


// =====================================
// 3. APPEND DATA ("a" mode)
// =====================================
// "a" = append mode
// - Adds content at end
$fptr = fopen($file, "a");

fwrite($fptr, "Line 3: Appended data\n");
fwrite($fptr, "Line 4: More appended data\n");

fclose($fptr);
echo "Data appended using 'a' mode<br>";


// =====================================
// 4. READ FILE ("r" mode)
// =====================================
// "r" = read mode (file must exist)
$fptr = fopen($file, "r");

echo "<h3>Reading file using fread():</h3>";
echo nl2br(fread($fptr, filesize($file)));

fclose($fptr);


// =====================================
// 5. READ FILE LINE BY LINE
// =====================================
$fptr = fopen($file, "r");

echo "<h3>Reading file line by line:</h3>";
while(!feof($fptr)){
    echo fgets($fptr) . "<br>";
}

fclose($fptr);


// =====================================
// 6. READ FILE CHARACTER BY CHARACTER
// =====================================
$fptr = fopen($file, "r");

echo "<h3>Reading file character by character:</h3>";
while(!feof($fptr)){
    echo fgetc($fptr);
}

fclose($fptr);


// =====================================
// 7. FILE SIZE
// =====================================
echo "<br><br>File size: " . filesize($file) . " bytes<br>";


// =====================================
// 8. FILE GET CONTENTS (EASY WAY)
// =====================================
echo "<h3>Using file_get_contents():</h3>";
echo nl2br(file_get_contents($file));


// =====================================
// 9. WRITE USING file_put_contents()
// =====================================
// Overwrites file
file_put_contents($file, "Overwritten using file_put_contents()\n");
echo "<br>File overwritten using file_put_contents()<br>";

// Append using FILE_APPEND
file_put_contents($file, "Appended using file_put_contents()\n", FILE_APPEND);
echo "Appended using file_put_contents()<br>";


// COPY
if(copy($file, "copy_demo.txt")){
    echo "✅ File copied successfully<br>";
} else {
    echo "❌ Copy failed<br>";
}

// RENAME
if(rename("copy_demo.txt", "renamed_demo.txt")){
    echo "✅ File renamed successfully<br>";
} else {
    echo "❌ Rename failed<br>";
}


// =====================================
// 12. DELETE FILE
// =====================================
// Uncomment to delete
// unlink("renamed_demo.txt");
// echo "File deleted<br>";


// =====================================
// 13. FILE PERMISSIONS (INFO)
// =====================================
echo "<br>File permissions: " . substr(sprintf('%o', fileperms($file)), -4);


// =====================================
// 14. CHECK READ/WRITE PERMISSIONS
// =====================================
if(is_readable($file)){
    echo "<br>File is readable";
}

if(is_writable($file)){
    echo "<br>File is writable";
}


// =====================================
// 15. ABSOLUTE PATH
// =====================================
echo "<br><br>Absolute path: " . realpath($file);


// =====================================
// END
// =====================================

?>