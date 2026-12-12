
<?php

// 1. String variable
// $name = "Abdullah ugaz";
// $lastname ="ugaz";

// 2. Integer variable
// $age = 25;

// 3. Float variable
// $height = 1.75;

// 4. Boolean variable
// $isStudent = false;

// 5. Display variables
// echo "My name is " . $name . "<br>";
// echo "lastname is " .$lastname. "<br>";
// echo "I am " . $age . " years old.<br>";
// echo "My height is " . $height . " meters.<br>";

// 6. If statement
// if ($isStudent) {
//     echo "I am  student.";
//  else if($isStudent ==! false) {
//     echo "i was student but just no. ";
// }
//  else {
//     echo "I am not  student.";
// }
// $name = "Abdullah";
// $age = 25;
// $height = 1.75;
// $weight = "4kg";
// $isStudent = false;
//  echo "Name: ". $name . "<br>";
// echo "Age: " . $age . "<br>";
// echo "Height: " . $height . "<br>";
// echo "weight:"  .$weight. "<br>";
// if ($isStudent) {
//     echo " i am a student";
// }
// else if ($isStudent ==! false ) {
//     echo "i was bu just no";
// }
// else {
//     echo " i am not student  " ."<br>" ;
// }
// oporetores * + - / %
// $num1 = 20;
// $num2 = 4;
//  disply calculate
// echo $num1 * $num2 . "<br>"; 
// echo $num1 - $num2 . "<br>"; 
// echo $num1 + $num2 . "<br>"; 
// echo $num1 / $num2 . "<br>"; 
// echo $num1 % $num2 . "<br>"; 
// $age = 25 ;
// $num1 = 10;
// $num2 = 20;
// var_dump($age > 18);
//  var_dump($num1 > $num2); 


// $colors = ["red","green ","blue" ];
// echo "<pre>";
// var_dump($colors);
// echo "</pre>";



// $age = 25;
// $hasID = true;

// $hasEmail = false;
// $hasPhone = true;

// var_dump($hasEmail || $hasPhone);
// var_dump($age >= 18 && $hasID == true);
// if statement

// if  ($day == "Mon") {
//     echo "Today is Monday";
// }
// else if ($day == "mon") {
//     echo "Today is Tuesday";
// }
// else if ($day == "Wed") {
//     echo "Today is Wednesday";
// }
// else if ($day == "Thu") {
//     echo "Today is Thursday";
// }
// else if ($day == "Fri") {
//     echo "Today is Friday";
// }
// else if ($day == "Sat") {
//     echo "Today is Saturday";
// }
// else if ($day == "Sun") {
//     echo "Today is Sunday";
// }
// else {
//     echo "it is not a valid day";
// }
// switch satement
// $day = "mon";
//  switch ($day) {
// case "mon" :
//     echo "Today is Monday";
//     break;
//     case "tue":
//         echo "today is tue";
//         break;
//         case "wed":
//             echo "today is wednesday";
//             break;
//     default:
//     echo "today is tuesday";
//  }

// loops 
//  while loop do while loop foreach loop


// for loop

// $a = 0;

// for ($i = 0; $i < 10; $i++) {
//     echo $i . "<br>";
// }
// while loop = condition ayuu kuxiranyahay
// $a = 0;
// $num = 50;

//     while ($a < 10) {
//         $num--;
//         $a++;
//     };
//     echo $num;
//     echo'<br>';
//     echo $a;
// do while loop hal mar ayeey wax soo saartaa
// $a = 0;
// $num = 50;

//     do {
//         $num--;
//         $a++;
//     } while ($a < 10);
//     echo $num;
//     echo'<br>';
//     echo $a;

// foreach loop waxaa  lo isticmaalaa array
// $ages = [25, 30, 35, 40, 45];
// foreach ($ages as $age) {
//     echo $age . "<br>";
// }
// arrays
// indexed array and associative array and multidimensional array

// indexed array


// $people = ["Abdullah", "Ali", "Ahmed"];
// print_r($people);
// echo $people[0] . "<br>";
// echo $people[1] . "<br>";
// echo $people[2] . "<br>";

// associative array
// $salary = [
//     "Abdullah" => 5000,
//     "Ali" => 6000,
//     "Ahmed" => 7000
// ];
// $salary["Abdullah"] = 5500; // Update Abdullah's salary
// echo "<pre>";
// print_r($salary);
// echo"</pre>";

// multidimensional array
// $grades = [
//     "Abdullah" => ["Math" => 90, "Science" => 85, "English" => 95],

//     "Ali" => ["Math" => "80", "Science" => 75, "English" => 85],

//     "Ahmed" => ["Math" => 70, "Science" => 65, "English" => 75]
// ];

// echo "<pre>";
// print_r($grades);
// echo"</pre>";
?>

<!-- GET
Name/value pairs are sent in the URL as query parameters.

not secure for sensitive data, as the information is visible in the URL and can be bookmarked or shared.
limit = 1024 characters in the URL, which can limit the amount of data that can be sent.
can not be used for large amounts of data or binary data.
php provides s_get superglobal array to access the data sent via GET method.
-->

<!-- POST
 send data through https header, which is more secure for sensitive data.
you can send  ascii, binary, or large amounts of data.
secure if the website uses HTTPS, as the data is encrypted during transmission.
Php provides a $_POST superglobal array to access the data sent via POST method. -->


// if (isset($_POST['name']) && isset($_POST['age'])) {
//     echo "Welcome " . $_POST['name'];
//     echo "<br>Your age is " . $_POST['age'];
//     exit();y
// }
// \
?>
<!-- 
<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    Name: <input type="text" name="name" id="name" required><br>

    Age: <input type="number" name="age" id="age" required><br>

    <input type="submit" value="Submit">
</form>  -->

    <!-- <label for="height">Height (in meters):</label>
    <input type="number" step="0.01" name="height" id="height" required><br>

    <label for="weight">Weight (in kg):</label>
    <input type="text" name="weight" id="weight" required><br>

    <label for="isStudent">Are you a student?</label>
    <input type="checkbox" name="isStudent" id="isStudent"><br>

    <input type="submit" value="Submit"> -->

    include and require

    <!-- read a file and write to it 
     
fopen() waa function loo isticmaalo furitaanka file.
 
fopen("filename", "mode");

    Mode	Shaqada
   r        	Akhri file jira
   w	    Qor file; wuxuu tirtiraa xogtii hore
   a	       Xog cusub ku dar dhammaadka file-ka
   r+	      Akhri iyo qor file jira
   w+     	Akhri iyo qor, laakiin xogtii hore wuu tirtiraa
   a+	     Akhri iyo ku dar xog cusub dhammaadka
    
    

    -->



<!-- 
    
3. fwrite() – Ku qorista File
fwrite() waa function loo isticmaalo in qoraal lagu geliyo file.
-->
    
<!-- 

file_put_contents() iyo file_get_contents()


<?php

file_put_contents("data.txt", "Hello Fahad");

?>
-->



<!-- 


<?php

$content = file_get_contents("data.txt");

echo $content;

?>
 -->
    ?>



    <!-- 
    
    
    Cookie	Session
Browser-ka ayaa lagu kaydiyaa	Xogta server-ka ayaa lagu kaydiyaa
Wuxuu yeelan karaa expiration time	Badanaa wuxuu ku xiran yahay session lifetime
Waxaa lagu akhriyaa $_COOKIE	Waxaa lagu akhriyaa $_SESSION
Xogta browser-ka ayaa qaadi karta	Xogta muhiimka ah server-ka ayay joogtaa-->


<!-- Amniga: Ha ku kaydin password ama xog sir ah Cookie caadi ah. Login systems-ka, isticmaal Sessions ama hab ammaan ah oo authentication ah. Cookies-ka authentication-ka waa in lagu ilaaliyaa HttpOnly, Secure iyo SameSite marka ay ku habboon yihiin. -->

    