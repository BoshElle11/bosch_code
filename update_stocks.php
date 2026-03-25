<?php
// Connect to your database
$conn = new mysqli("localhost", "root", "", "products");

$id = $_POST['product_id'];
$qty = $_POST['quantity'];

// SQL to decrease stock
$sql = "UPDATE shop_product SET stocks = stocks - $qty WHERE product_id = $id";
$conn->query($sql);

echo "Success";
?>