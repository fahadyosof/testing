<?php
include "connaction.php";

if(isset($_POST["insert"])){

$stafid = $_POST["employee_id"];
$stafname = $_POST["employee_name"];
$stafdepartment = $_POST["employee_department"];

// preparing query

$query = "insert into impolyee(id,name,department) values('$stafid','$stafname','$stafdepartment')";

$result = $connaction->query($query);
if($result){
    echo "data inserted successfully";
}else{
    echo "Error: " . $connaction->error;
}
}
?> 