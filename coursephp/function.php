<?php

$user = [
    "name" => "Abdullah",
    "age" => 25,
    "city" => "Mogadishu"
];

foreach ($user as $key => $value) {
    echo $key . " : " . $value . "<br>";
}
// supper globals
// $_GET, $_POST, $_SESSION, $_COOKIE new 
// file inclution   // include, include_once, require, require_once

$students = [
    [
        "name" => "Ahmed",
        "age" => 22
    ],
    [
        "name" => "Ali",
        "age" => 25
    ],
    [
        "name" => "Omar",
        "age" => 20
    ]
];
foreach($students as $student) {
echo $student["name"] . "<br>";
echo $student["age"] . "<br>";

}

?>


