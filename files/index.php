<!-- <?php

$fptr = fopen("myfile.txt", "r");
$fptr1 = fopen("myfile.txt", "r");
// echo var_dump($fptr);
if(!$fptr){
    die("Unable to open this file.Please enter a valid filename");
}
$content = fread($fptr, filesize("myfile.txt"));
// $getsContent=fgets($fptr1);
fclose($fptr);
echo $content;
echo "</br>";
// echo $getsContent;
// echo "</br>";
// echo fgets($fptr1);
while(!feof($fptr1)){
    echo fgets($fptr1)."</br>";
}
fclose($fptr1);
echo "</br>";
?> -->
<?php

$file = "myfile.txt";

// ------------------------------------------
// 1. CHECK FILE EXISTS
// ------------------------------------------
if(!file_exists($file)){
    die("File does not exist");
}

// ------------------------------------------
// 2. READ FULL FILE
// ------------------------------------------
echo "<h3>Full Content:</h3>";
echo nl2br(file_get_contents($file));

// ------------------------------------------
// 3. READ LINE BY LINE
// ------------------------------------------
echo "<h3>Line by Line:</h3>";
$fptr = fopen($file, "r");

while(($line = fgets($fptr)) !== false){
    echo $line . "<br>";
}
fclose($fptr);

// ------------------------------------------
// 4. READ CHARACTER BY CHARACTER
// ------------------------------------------
echo "<h3>Character by Character:</h3>";
$fptr = fopen($file, "r");

while(($char = fgetc($fptr)) !== false){
    echo $char;
}
fclose($fptr);

// ------------------------------------------
// 5. FILE POINTER DEMO
// ------------------------------------------
echo "<h3>File Pointer Demo:</h3>";
$fptr = fopen($file, "r");

fseek($fptr, 20); // move pointer
echo "After fseek(20): " . fgets($fptr) . "<br>";

rewind($fptr); // reset
echo "After rewind: " . fgets($fptr);

fclose($fptr);


?>