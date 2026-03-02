<?php
require "db.php";

$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc();
$totalSales = $conn->query("SELECT SUM(total) as sales FROM orders")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Dashboard</h2>

<div class="dashboard">

<div class="card">
<h3>Total Orders</h3>
<p><?= $totalOrders['total'] ?></p>
</div>

<div class="card">
<h3>Total Revenue</h3>
<p><?= $totalSales['sales'] ?></p>
</div>

</div>

<br>
<a href="index.php">Back Home</a>

</body>
</html>