<?php

$name = "Kim Charles";
$greeting = "Welcome Back";

if ($name) {
    $greeting .= ", " . $name;
}

$product = "Cookies n Cream Flavored Ice Cream!";
$cost = 10;
$totals = [];

for ($i = 1; $i <= 15; $i++){
    $subtotal = $cost * $i;

    $discount = ($cost / 100) * (4 * $i);

    $totals[$i] = $subtotal - $discount;

}

?>
<!DOCTYPE html>
<html>
<?php require 'includes/header.php'; ?>

<body>
 
    
    <p><?= $greeting ?> <?= $name ?></p>
    <p>Our Product: <?= $product ?></p>
    <table>
        <tr>
            <th>Packs</th>
            <th>Price</th>
        </tr>

        <?php
        foreach ($totals as $quantity => $price){
            echo "<tr>";

            echo "<td>" . $quantity . " " . ($quantity > 1 ? "packs" : "pack") . "</td>";

            echo "<td>$" . number_format($price, 2) . "</td>";

            echo "</tr>";

        }
        ?>
    </table>
    </body>
    <?php include 'includes/footer.php'; ?>
    </html>
