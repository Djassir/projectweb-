<?php
require "db.php";

$supplier_id = $_POST['supplier_id'];
$product_id  = $_POST['product_id'];
$quantity    = $_POST['quantity'];
$unit_price  = $_POST['unit_price'];

$total = $quantity * $unit_price;

$stmt = $conn->prepare("
    INSERT INTO orders (supplier_id, product_id, quantity, unit_price, total)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("iiidd", $supplier_id, $product_id, $quantity, $unit_price, $total);
$stmt->execute();

$order_id = $stmt->insert_id;

// Redirect to receipt page
header("Location: receipt.php?id=" . $order_id);
exit();