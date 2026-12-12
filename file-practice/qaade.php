<?php
include"conna.php";
// when we ned to regiseter a student we need to insert the data into the databasec
if(isset($_POST['insert'])){

$studentid = $_POST['student_id'];
$studentname = $_POST['student_name'];
$studentclass = $_POST['student_class'];


// preparing query
$query = "insert into student(id,name,class) values('$studentid','$studentname','$studentclass')";
$result = $CONNA->query($query);
if($result){
    echo "data inserted successfully";
}else{
    echo "Error: " . $CONNA->error;
}
}








?>