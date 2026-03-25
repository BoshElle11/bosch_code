<?php
session_start();

if (isset($_POST['id'])) {
    $product_id = $_POST['id'];

    // If item is already in cart, increase quantity; otherwise, add new item
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    // Return a simple success message for the Javascript to catch
    echo "success";
}
?>