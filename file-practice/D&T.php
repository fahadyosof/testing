<?php
date_default_timezone_set("Africa/Mogadishu")  ;
// echo date("Y-m-d") . "<br>";
// echo date("H:i:s A") . "<br>";

?>
<?php

$date = strtotime("tomorrow") ;
strtotime("yesterday");
strtotime("next Monday");
strtotime("+7 days");
strtotime("+1 month");

echo date("Y-m-d", $date) . "<br>";

?>
<?php


// echo date("h:i:s A")  . "<br>";
// echo date("H:i:s");

?>

<?php

echo date("Y-m-d H:i:s");

?>


<!-- Xarafka	Macnaha
h	Saacad (12-hour format)
H	Saacad (24-hour format)
i	Daqiiqado
s	Ilbiriqsiyo
A	AM ama PM -->


<!-- strtotime("yesterday");
strtotime("next Monday");
strtotime("+7 days");
strtotime("+1 month");
 -->


<?php

date_default_timezone_set("Africa/Mogadishu");

echo "Today: " . date("Y-m-d");

echo "<br>";

echo "Current Time: " . date("h:i:s A");

echo "<br>";

echo "Tomorrow: " . date("Y-m-d", strtotime("tomorrow"));
echo "<br>";
?>



<!-- session -->
 <?php

// session_start();

// $_SESSION["username"] = "Fahad";

// echo "Session Created!";


// ?>
// <?php
// session_start();
// echo $_SESSION["username"];

?>

<?php

session_start();

$_SESSION["name"] = "Ahmed";

echo $_SESSION["name"];

?>

<?php

session_start();

$_SESSION['username'] = "Ahmed";
$_SESSION['age'] = 25;

// Delete username
unset($_SESSION['username']);

echo $_SESSION['age'];

?>


<?php

session_start();

$_SESSION['username'] = "Ahmed";
$_SESSION['age'] = 25;

session_destroy();

?>