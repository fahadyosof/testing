
<?php

// 1. Write to file
$file = fopen("data.txt", "w");

fwrite($file, " i am wepsite developer");

fclose($file);


// 2. Read from file
$file = fopen("data.txt", "r");

$content = fread($file, filesize("data.txt"));

echo $content;

fclose($file);

?>
