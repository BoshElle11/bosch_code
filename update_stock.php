<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $qty = $_POST['qty'];

    // Update the stock count in the database
    $sql = "UPDATE shop_product SET stocks = stocks - ? WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $qty, $id);
    
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error";
    }
    
    $stmt->close();
    $conn->close();
}
?>