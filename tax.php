<?php
$phoneModel = "Galaxy S21";
$basePrice = 45000;
$isImported = true;

if ($isImported) {
    $tax = $basePrice * 0.20;
} else {
    $tax = 0;
}

$finalPrice = $basePrice + $tax;
echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";
?>