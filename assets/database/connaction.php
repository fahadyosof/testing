<?php

$connaction = new mysqli("localhost", "root", "", "mydb");
if ($connaction->connect_error) {
    echo $connaction->error ;
}else{
echo "connection successful";
}
?>
 


 