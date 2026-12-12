<!DOCTYPE html>
<html>
<head>
    <title>My Website</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php require "header.php"; ?>
<?php

$file = fopen("data.txt", "w");

fwrite($file, "Hello Fahad");

fclose($file);

?>

<h2>Welcome to Home Page</h2>

<p>This is my first PHP website.</p>

<?php include "footer.php"; ?>

</body>
</html>


<!-- 

<?php

$file = fopen("data.txt", "r");

$content = fread($file, filesize("data.txt"));

echo $content;

fclose($file);

?>

-->