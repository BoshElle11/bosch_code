<?php
include 'db.php'; // Ensure this matches your database connection file name

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $qty = $_POST['qty'];

    // SQL to decrease the stock based on the ID
    $sql = "UPDATE shop_product SET stocks = stocks - $qty WHERE product_id = $id AND stocks >= $qty";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "success";
        } else {
            echo "Out of stock!";
        }
    } else {
        echo "Error: " . $conn->error;
    }
}
?>