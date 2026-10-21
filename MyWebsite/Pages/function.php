<?php

/*function displaymessage(){
    echo"welcome to PHP functions! <br>";
}
displaymessage();
displaymessage();
displaymessage();


function displayStudent(){
    echo"Name: Juan dela Cruz<br>";
    echo "Program: BSIT<br>";
    echo "Year Level: 2nd Year<br>";
}

displayStudent();

function greetStudent($name){
    echo "hello $name! <br>";
}
greetStudent("Juan");


function displayStudent(){
    echo "<h2>Student Information</h2>";
    echo"Name: Juan dela Cruz<br>";
    echo "Program: BSIT<br>";
    echo "Year Level: 2nd Year<br>";
}

displayStudent();




function displayStudent($name, $program,$age){
    echo"Student Name: $name<br>";
    echo "Program: $program<br>";
    echo "Age: $age<br>";
}

displayStudent("Juan dela Cruz", "BSIT", 20);
*/
function getMesssage(){
    return "Welcome to PHP functions! <br>";
}

$name = "Juan dela Cruz";

function displayStudent(){
   global $name;
    echo "$name<br>";
}

displayStudent();
$message = getMesssage();
echo $message;

function calculateTotal(){

}
?>