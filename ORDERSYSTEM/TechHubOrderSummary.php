<?php
$mousepad=0;
$USB=0;
$laptopstand=0;
$name = $_POST["name"];
$email = $_POST["email"];
$PhoneNum = $_POST["phone"];
$product = $_POST["product"];
$unitprice;
$deliveryCOST;
$quantity = $_POST["quantity"] ;
$delivery= $_POST["delivery"];
$mousepad=$_POST["mousepad"];
$USB=$_POST["usb"];
$laptopstand=$_POST["laptopstand"];

$mousepadprt;
$USBprt;
$laptopstandprt;


if($product=="Keyboard"){
$unitprice=500;
}
if($product=="Mouse"){
$unitprice=100;
}
if($product=="Monitor"){
$unitprice=300;
}
if($delivery=="Pickup"){
    $deliveryCOST=50;
}
if($delivery=="Delivery"){
    $deliveryCOST=100;
}
if($mousepad==50){
    $mousepadprt="$50";
}else{
    $mousepadprt="-";
    $mousepad=0;
}
if($USB==100){
    $USBprt="$100";
}else{
    $USBprt="-";
    $USB=0;
}
if($laptopstand==250){
    $laptopstandprt="$50";
}else{
    $laptopstandprt="-";
    $laptopstand=0;
}
$accessoriesTOTAL= $mousepad+$USB+$laptopstand;

$subtotal=$quantity*$unitprice;
$totalamaount=$subtotal+$accessoriesTOTAL+$deliveryCOST;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub Order Form</title>
</head>
<body>
    <h1>TechHub Order Summary</h1>
        <h2>Thank you!</h2>
        <p>your order has been recieved.</p>

        <h2>Customer Information</h2>
        <p>Name: <?php echo $name ?></p>
        <p>Email:<?php echo $email ?> </p>
        <p>Phone:<?php echo $PhoneNum ?> </p>

        <h2>Order Details</h2>
        <p>Product: <?php echo $product ?></p>
        <p>Unit Price: $<?php echo $subtotal ?>  </p>
        <p>Quantity:<?php echo $quantity ?> </p>
        <p>Subtotal: $<?php echo $subtotal?>  </p>

        <h2>Delivery option</h2>
        <p>Delivery: <?php echo $delivery ?> ($<?php echo $deliveryCOST?>)</p>
        
        <h2>Additional Accessories</h2>
        <p>Mouse Pad: <?php echo $mousepadprt ?></p>
        <p>USB: <?php echo $USBprt ?>  </p>
        <p>Laptop Stand: <?php echo $laptopstandprt ?> </p>
        <p>Accessories Total: $<?php echo $accessoriesTOTAL?>  </p>

        <h2>TOTAL AMOUNT</h2>
        <h1>$ <?php echo $totalamaount?></h1>
        <p>We apperiate your Support!</p>
        <p>- TechHub -</p>





</body>