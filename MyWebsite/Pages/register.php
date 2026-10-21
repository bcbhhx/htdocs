<?php
$name = $_POST["fullname"];
$email = $_POST["email"];
$password = $_POST["password"];
$age = $_POST["age"];
$birthdate = $_POST["birthdate"];
$gender = $_POST["gender"];
$program = $_POST["program"];
$address = $_POST["address"];


function displayStudent($name, $email, $password, $age, $birthdate, $gender, $program, $address){
    echo "<h2>Student Information</h2>";
    echo "Full Name: $name<br>";
    echo "Email Address: $email<br>";
    echo "Password: $password<br>";
    echo "Age: $age<br>";
    echo "Birth date: $birthdate<br>";
    echo "Gender: $gender<br>";
    echo "Program: $program<br>";
    echo "Address: $address<br>";
}

function createRegistrationMessage($name, $program) {
 $message = $name . " is registered under " . $program . ".";
 return $message;
}


displayStudent($name, $email, $password, $age, $birthdate, $gender, $program, $address);
$message = createRegistrationMessage($name, $program);
echo "<p>" . $message . "</p>";


?>