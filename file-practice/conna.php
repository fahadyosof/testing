<?php 
// object oriented programming
// procedural programming

// must

// host 
// user
// password
// database name

$CONNA = new mysqli("localhost", "root", "", "mydb");
if ($CONNA->connect_error) {
    echo $CONNA->error;
}else{
    echo "connection successful";
}
    
?>


