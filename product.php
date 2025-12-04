<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset="UTF-8">
    <meta name='viewport' content="width=device-width, inital-scale=1.0">
     <link rel="stylesheet" href="styles.css">
     <title>SN Candies</title> 
</head>
</html>

<?php
$user = "Sean";
$greet = "Hello";

if (!empty($user)) {
    $greet = "Hello, " . $user;
}

$product = "Assorted Candies"; 
$cost = 10;
$totals = [];

for ($i = 1; $i <= 15; $i++) {
    $subtotal = ($cost * $i);
    $discount = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>

<?php require 'header.php'; ?>

<h1><?= $greet ?>!</h1>

<h2>Prices for <?= $product ?></h2>

<table>
    <tr>
        <th>Quantity</th>
        <th>Total Price</th>
    </tr>

    <?php foreach ($totals as $quantity => $price): ?>
        <tr>
            <td>
                <?= $quantity ?> pack<?= ($quantity == 1 ? "" : "s") ?>
            </td>
            <td>
                ₱<?= number_format($price, 2) ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php include 'footer.php'; ?>