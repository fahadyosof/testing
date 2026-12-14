<?php

$connaction = new mysqli("localhost", "root", "", "mydb");

if ($connaction->connect_error) {
    die("Connection failed: " . $connaction->connect_error);
}


?>  