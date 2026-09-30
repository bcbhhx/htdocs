<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>my first PHP page</title>
</head>
<body>
<h1>Welcome to my website</h1>
<?php
$prelim=85;
$midterm=90;
$final=88;

$average=($prelim+$midterm+$final)/3;

$quantity=5;
$price=100;

$total=$quantity*$price;

echo "Average: ";
echo $average;
echo "<br>";
echo "Total: ";
echo $total;
$name ="Christian Jade";
$age = 20;
$Grade = 99;
$isStudent = true;


?>


<h2>Student Information</h2>
<p>Name: <?php echo $name; ?></p>
<p>Age: <?php echo $age; ?></p> 
<p>Grade: <?php echo $Grade; ?></p>
<p>Is Student: <?php echo $isStudent; ?></p>
<h2>Student grades</h2>
<p>Prelim: <?php echo $prelim; ?></p>
<p>Midterm: <?php echo $midterm; ?></p>
<p>Final: <?php echo $final; ?></p>
<p>Average: <?php echo $average; ?></p>
</body>
</html>