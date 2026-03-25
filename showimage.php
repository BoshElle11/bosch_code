<?php
include 'db.php';

if (!isset($_GET['id'])) die("No ID specified.");

$id = intval($_GET['id']);

$sql = "SELECT product_image FROM shop_product WHERE product_id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) die("No image found.");

$row = $result->fetch_assoc();

$finfo = finfo_open();
$type = finfo_buffer($finfo, $row['product_image'], FILEINFO_MIME_TYPE);
finfo_close($finfo);

header("Content-Type: $type");
echo $row['product_image']
?>