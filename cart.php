<?php
session_start();
echo "<h2>Your Cart Items:</h2>";

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id) {
        // Here you would normally fetch the name/price from your DB using the $id
        echo "Product ID: " . $id . "<br>";
    }
} else {
    echo "Your cart is empty!";
}
?>