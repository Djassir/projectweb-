<?php
require "db.php";

$id = $_GET['id'];

$order = $conn->query("
SELECT orders.*, suppliers.name 
FROM orders 
JOIN suppliers ON orders.supplier_id = suppliers.id
WHERE orders.id = $id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="receipt">
<h2>Order Receipt</h2>

<p><strong>Supplier:</strong> <?= $order['name'] ?></p>
<p><strong>Quantity:</strong> <?= $order['quantity'] ?></p>
<p><strong>Unit Price:</strong> <?= $order['unit_price'] ?></p>
<p><strong>Total:</strong> <?= $order['total'] ?></p>
<p><strong>Date:</strong> <?= $order['created_at'] ?></p>

<button onclick="window.print()">Print Receipt</button>

</div>

<br>
<a href="index.php">Back Home</a>

</body>
</html>