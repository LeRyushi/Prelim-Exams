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
$pagbati = "Hello, " . $user;
$offer = [
    "Assorted Candies",  
    5,                   
    80,                  
    65                   
];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>


<?php require 'header.php'; ?>

<div class="saving-circle">
    Save ₱<?= $saving ?>
</div>

<h1><?= $pagbati ?>!</h1>

<p>
    Buy <strong><?= $offer[1] ?></strong> packs of 
    <strong><?= $offer[0] ?></strong> and enjoy a huge discount!
</p>

<p>
    Regular Price: ₱<?= $reg_price ?><br>
    Discounted Price: ₱<?= $offer_price ?>
</p>

<?php include 'footer.php'; ?>
