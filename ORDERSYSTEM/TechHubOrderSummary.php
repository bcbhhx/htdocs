<?php
// Price lists (kept on the server so the prices can't be changed from the browser)
$products        = ["Keyboard" => 500, "Mouse" => 100, "Monitor" => 300];
$deliveryCosts   = ["Pickup" => 50, "Delivery" => 100];
$accessoryPrices = ["mousepad" => 50, "usb" => 100, "laptopstand" => 250];

// Escape anything the user typed before printing it
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Read the form data (unchecked checkboxes are not sent at all, so use ??)
$name     = $_POST["name"]     ?? "";
$email    = $_POST["email"]    ?? "";
$PhoneNum = $_POST["phone"]    ?? "";
$product  = $_POST["product"]  ?? "";
$delivery = $_POST["delivery"] ?? "";
$quantity = max(1, (int)($_POST["quantity"] ?? 1));

// Make sure the order is valid before calculating anything
if (!isset($products[$product]) || !isset($deliveryCosts[$delivery])) {
    echo "Invalid order. Please go back and fill out the form.";
    exit;
}

$unitprice    = $products[$product];
$deliveryCOST = $deliveryCosts[$delivery];

// Accessories: checked = price, unchecked = 0
$mousepad    = isset($_POST["mousepad"])    ? $accessoryPrices["mousepad"]    : 0;
$USB         = isset($_POST["usb"])         ? $accessoryPrices["usb"]         : 0;
$laptopstand = isset($_POST["laptopstand"]) ? $accessoryPrices["laptopstand"] : 0;

// Text to display for each accessory
$mousepadprt    = $mousepad    ? "$" . $mousepad    : "-";
$USBprt         = $USB         ? "$" . $USB         : "-";
$laptopstandprt = $laptopstand ? "$" . $laptopstand : "-";

$accessoriesTOTAL = $mousepad + $USB + $laptopstand;
$subtotal         = $quantity * $unitprice;
$totalamount      = $subtotal + $accessoriesTOTAL + $deliveryCOST;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub Order Summary</title>
</head>
<body>
    <h1>TechHub Order Summary</h1>
    <h2>Thank you!</h2>
    <p>Your order has been received.</p>

    <h2>Customer Information</h2>
    <p>Name: <?php echo e($name); ?></p>
    <p>Email: <?php echo e($email); ?></p>
    <p>Phone: <?php echo e($PhoneNum); ?></p>

    <h2>Order Details</h2>
    <p>Product: <?php echo e($product); ?></p>
    <p>Unit Price: $<?php echo $unitprice; ?></p>
    <p>Quantity: <?php echo $quantity; ?></p>
    <p>Subtotal: $<?php echo $subtotal; ?></p>

    <h2>Delivery Option</h2>
    <p>Delivery: <?php echo e($delivery); ?> ($<?php echo $deliveryCOST; ?>)</p>

    <h2>Additional Accessories</h2>
    <p>Mouse Pad: <?php echo $mousepadprt; ?></p>
    <p>USB: <?php echo $USBprt; ?></p>
    <p>Laptop Stand: <?php echo $laptopstandprt; ?></p>
    <p>Accessories Total: $<?php echo $accessoriesTOTAL; ?></p>

    <h2>TOTAL AMOUNT</h2>
    <h1>$<?php echo $totalamount; ?></h1>
    <p>We appreciate your support!</p>
    <p>- TechHub -</p>
</body>
</html>