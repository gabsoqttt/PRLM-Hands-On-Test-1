<?php

$username = "Kim Charles";
$greeting = "Hello";
$offer = [
    'item' => 'Cookies n Cream Flavored Ice Cream',
    'quantity' => 5,
    'normal' => 10,
    'discount' => 9.6
];

$usual_price = $offer['quantity'] * $offer['normal'];
$offer_price = $offer['quantity'] * $offer['discount'];
$saving = $usual_price - $offer_price;

?>

<!DOCTYPE html>
<html lang="en">
<?php require 'includes/header.php'; ?>


<body>

    <h2>Special Christmas OFFER</h2>
    <p><?php echo $greeting ?> <?php echo $username ?></p>
    <p>A Special Christmas Offer: Buy <?= $offer['quantity']?> packs of <?= $offer['item'] ?> for $<?= $offer_price ?></p>
    <p>(usual price $<?= $usual_price ?>)</p>
</body>

<?php include "includes/footer.php"; ?>
</html>